<?php

namespace App\Http\Controllers;

use App\Models\CrmSetting;
use App\Models\Product;
use App\Models\product_warehouse;
use App\Models\ProductVariant;
use App\Models\Warehouse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;

class WarehouseController extends Controller
{
    // ----------- GET ALL  Warehouse --------------\\

    public function index(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'view', Warehouse::class);

        // How many items do you want to display.
        $perPage = $request->limit;
        $pageStart = \Request::get('page', 1);
        // Start displaying items from this number;
        $offSet = ($pageStart * $perPage) - $perPage;
        $order = $request->SortField;
        $dir = $request->SortType;

        $warehouses = Warehouse::where('deleted_at', '=', null)

        // Search With Multiple Param
            ->where(function ($query) use ($request) {
                return $query->when($request->filled('search'), function ($query) use ($request) {
                    return $query->where('name', 'LIKE', "%{$request->search}%")
                        ->orWhere('mobile', 'LIKE', "%{$request->search}%")
                        ->orWhere('country', 'LIKE', "%{$request->search}%")
                        ->orWhere('city', 'LIKE', "%{$request->search}%")
                        ->orWhere('zip', 'LIKE', "%{$request->search}%")
                        ->orWhere('address', 'LIKE', "%{$request->search}%")
                        ->orWhere('email', 'LIKE', "%{$request->search}%");
                });
            });
        $totalRows = $warehouses->count();
        if ($perPage == '-1') {
            $perPage = $totalRows;
        }
        $warehouses = $warehouses->offset($offSet)
            ->limit($perPage)
            ->orderBy($order, $dir)
            ->get();

        return response()->json([
            'warehouses' => $warehouses,
            'totalRows' => $totalRows,
        ]);
    }

    // ----------- "Hide e-commerce pages" switch (crm_settings) --------------\\

    public function getHideEcommercePages(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'view', Warehouse::class);

        return response()->json([
            'hide_ecommerce_pages' => (bool) CrmSetting::current()->hide_ecommerce_pages,
        ]);
    }

    public function setHideEcommercePages(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'update', Warehouse::class);

        $request->validate(['hide_ecommerce_pages' => 'required|boolean']);

        $setting = CrmSetting::current();
        $setting->hide_ecommerce_pages = $request->boolean('hide_ecommerce_pages');
        $setting->save();

        return response()->json([
            'success' => true,
            'hide_ecommerce_pages' => (bool) $setting->hide_ecommerce_pages,
        ]);
    }

    // ----------- Store new Warehouse --------------\\

    public function store(Request $request)
    {
        $this->authorizeForUser($request->user('api'), 'create', Warehouse::class);

        request()->validate([
            'name' => 'required',
        ]);

        $logo = $this->storeLogo($request);

        \DB::transaction(function () use ($request, $logo) {

            $Warehouse = new Warehouse;
            $Warehouse->name = $request['name'];
            $Warehouse->address = $request['address'];
            $Warehouse->mobile = $request['mobile'];
            $Warehouse->country = $request['country'];
            $Warehouse->city = $request['city'];
            $Warehouse->zip = $request['zip'];
            $Warehouse->email = $request['email'];
            $Warehouse->invoice_footer = $request['invoice_footer'];
            $Warehouse->logo = $logo;
            $Warehouse->save();

            $products = Product::where('deleted_at', '=', null)->get(['id', 'type']);

            if ($products) {
                foreach ($products as $product) {
                    $product_warehouse = [];
                    $Product_Variants = ProductVariant::where('product_id', $product->id)
                        ->where('deleted_at', null)
                        ->get();

                    if ($Product_Variants->isNotEmpty()) {
                        foreach ($Product_Variants as $product_variant) {

                            $product_warehouse[] = [
                                'product_id' => $product->id,
                                'warehouse_id' => $Warehouse->id,
                                'product_variant_id' => $product_variant->id,
                                'manage_stock' => $product->type == 'is_service' ? 0 : 1,
                            ];
                        }
                    } else {
                        $product_warehouse[] = [
                            'product_id' => $product->id,
                            'warehouse_id' => $Warehouse->id,
                            'product_variant_id' => null,
                            'manage_stock' => $product->type == 'is_service' ? 0 : 1,
                        ];
                    }

                    product_warehouse::insert($product_warehouse);
                }
            }

        }, 10);

        return response()->json(['success' => true]);
    }

    // ------------ function show -----------\\

    public function show($id)
    {
        //

    }

    // -----------Update Warehouse --------------\\

    public function update(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'update', Warehouse::class);

        request()->validate([
            'name' => 'required',
        ]);

        $Warehouse = Warehouse::where('deleted_at', '=', null)->findOrFail($id);

        $Warehouse->update([
            'name' => $request['name'],
            'address' => $request['address'],
            'mobile' => $request['mobile'],
            'country' => $request['country'],
            'city' => $request['city'],
            'zip' => $request['zip'],
            'email' => $request['email'],
            'invoice_footer' => $request['invoice_footer'],
            'logo' => $this->storeLogo($request, $Warehouse->logo),
        ]);

        return response()->json(['success' => true]);
    }

    // ----------- Delete  Warehouse --------------\\

    /**
     * Save an uploaded branch logo into public/images and return its filename.
     *
     * Keeps the current logo when no new file is sent, and clears it when the
     * form explicitly asks for it (remove_logo). Branch logos are optional: an
     * empty one makes the invoice header fall back to the company logo.
     */
    private function storeLogo(Request $request, $current = null)
    {
        if ($request->boolean('remove_logo')) {
            $this->deleteLogo($current);

            return null;
        }

        if (! $request->hasFile('logo') || ! $request->file('logo')->isValid()) {
            return $current;
        }

        $image = $request->file('logo');
        $filename = rand(11111111, 99999999).$image->getClientOriginalName();

        Image::make($image->getRealPath())
            ->resize(800, 800, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save(public_path('/images/'.$filename));

        $this->deleteLogo($current);

        return $filename;
    }

    private function deleteLogo($filename)
    {
        if (! $filename || $filename === 'logo-default.png') {
            return;
        }

        $path = public_path('/images/'.$filename);
        if (file_exists($path) && is_file($path)) {
            @unlink($path);
        }
    }

    public function destroy(Request $request, $id)
    {
        $this->authorizeForUser($request->user('api'), 'delete', Warehouse::class);

        \DB::transaction(function () use ($id) {

            Warehouse::whereId($id)->update([
                'deleted_at' => Carbon::now(),
            ]);

            product_warehouse::where('warehouse_id', $id)->update([
                'deleted_at' => Carbon::now(),
            ]);

        }, 10);

        return response()->json(['success' => true]);
    }

    // -------------- Delete by selection  ---------------\\

    public function delete_by_selection(Request $request)
    {

        $this->authorizeForUser($request->user('api'), 'delete', Warehouse::class);

        \DB::transaction(function () use ($request) {
            $selectedIds = $request->selectedIds;
            foreach ($selectedIds as $warehouse_id) {
                Warehouse::whereId($warehouse_id)->update([
                    'deleted_at' => Carbon::now(),
                ]);

                product_warehouse::where('warehouse_id', $warehouse_id)->update([
                    'deleted_at' => Carbon::now(),
                ]);
            }

        }, 10);

        return response()->json(['success' => true]);
    }

    // ----------- GET ALL  Warehouse --------------\\

    public function Get_Warehouses()
    {
        $Warehouses = Warehouse::where('deleted_at', '=', null)->get();

        return response()->json($Warehouses);
    }
}
