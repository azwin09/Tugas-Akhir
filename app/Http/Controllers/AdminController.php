<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\Slide;
use App\Models\Refund;
use App\Services\BrandService;
use App\Services\CategoryService;
use App\Services\ColorService;
use App\Services\SizeService;
use App\Services\ContactService;
use App\Services\CouponService;
use App\Services\OrderService;
use App\Services\ProductService;
use App\Services\SlideService;
use Carbon\Carbon;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;
use function PHPUnit\Framework\returnValueMap;

class AdminController extends Controller
{
    protected $brandService;
    protected $categoryService;
    protected $colorService;
    protected $sizeService;
    protected $productService;
    protected $couponService;
    protected $orderService;
    protected $slideService;
    protected $contactService;
    public function __construct(
        BrandService $brandService,
        CategoryService $categoryService,
        ColorService $colorService,
        SizeService $sizeService,
        ProductService $productService,
        CouponService $couponService,
        OrderService $orderService,
        SlideService $slideService,
        ContactService $contactService,
    ) {
        $this->brandService = $brandService;
        $this->categoryService = $categoryService;
        $this->colorService = $colorService;
        $this->sizeService = $sizeService;
        $this->productService = $productService;
        $this->couponService = $couponService;
        $this->orderService = $orderService;
        $this->slideService = $slideService;
        $this->contactService = $contactService;
    }

    //halaman index
    public function index(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));
        $bulan = $request->input('bulan', null);
        $orders = Order::orderBy('created_at', 'ASC')->get()->take(5);



        // Query untuk grafik bulanan (sudah benar)
        $query = "SELECT 
        MONTH(created_at) AS MonthNo,
        DATE_FORMAT(created_at, '%b') AS MonthName,
        SUM(total) AS TotalAmount,
        SUM(IF(status = 'ordered', total, 0)) AS TotalOrderedAmount,
        SUM(IF(status = 'delivered', total, 0)) AS TotalDeliveredAmount,
        SUM(IF(status = 'canceled', total, 0)) AS TotalCanceledAmount,
        SUM(IF(status = 'completed', total, 0)) AS TotalCompletedAmount,
        COUNT(*) AS Total
        FROM orders
        WHERE YEAR(created_at) = ?";

        $params = [$tahun];

        if ($bulan) {
            $query .= " AND MONTH(created_at) = ?";
            $params[] = $bulan;
        }

        $query .= " GROUP BY MONTH(created_at), DATE_FORMAT(created_at, '%b') ORDER BY MONTH(created_at)";

        $monthlyDatas = DB::select($query, $params);

        $categories = collect($monthlyDatas)->pluck('MonthName')->toArray();
        $AmountM = collect($monthlyDatas)->pluck('TotalAmount')->toArray();
        $OrderedAmountM = collect($monthlyDatas)->pluck('TotalOrderedAmount')->toArray();
        $DeliveredAmountM = collect($monthlyDatas)->pluck('TotalDeliveredAmount')->toArray();
        $CanceledAmountM = collect($monthlyDatas)->pluck('TotalCanceledAmount')->toArray();
        $CompletedAmountM = collect($monthlyDatas)->pluck('TotalCompletedAmount')->toArray();

        // Query untuk dashboardDatas (rekap per bulan)
        $dashboardQuery = "SELECT 
        SUM(total) AS TotalAmount,
        SUM(IF(status = 'ordered', total, 0)) AS TotalOrderedAmount,
        SUM(IF(status = 'delivered', total, 0)) AS TotalDeliveredAmount,
        SUM(IF(status = 'canceled', total, 0)) AS TotalCanceledAmount,
        SUM(IF(status = 'completed', total, 0)) AS TotalCompletedAmount,
        COUNT(*) AS Total,
        SUM(IF(status = 'ordered', 1, 0)) AS TotalOrdered,
        SUM(IF(status = 'delivered', 1, 0)) AS TotalDelivered,
        SUM(IF(status = 'canceled', 1, 0)) AS TotalCanceled,
        SUM(IF(status = 'completed', 1, 0)) AS TotalCompleted
        FROM orders
        WHERE YEAR(created_at) = ?";
        $dashboardParams = [$tahun];

        if ($bulan) {
            $dashboardQuery .= " AND MONTH(created_at) = ?";
            $dashboardParams[] = $bulan;
        }

        $dashboardDatas = DB::select($dashboardQuery, $dashboardParams);

        return view("admin.index", compact(
            'orders',
            'dashboardDatas',
            'AmountM',
            'OrderedAmountM',
            'DeliveredAmountM',
            'CanceledAmountM',
            'CompletedAmountM',
            'categories',
            'tahun'
        ));
    }


    //brand
    public function brands(Request $request)
    {
        $brands = Brand::query();

        if ($request->filled('name')) {
            $brands->where('name', 'like', '%' . $request->name . '%');
        }

        $brands = $brands->paginate(10);

        return view('admin.brands.brands-home', compact('brands'));
    }
    public function add_brands()
    {
        return view("admin.brands.brands-add");
    }
    public function brands_store(Request $request)
    {
        $this->brandService->storeBrand($request);
        return redirect()->route('admin.brands')->with('status', 'Brand Berhasil Ditambahkan!');
    }
    public function brands_edit($brand_id)
    {
        $brand = $this->brandService->getBrandById($brand_id);
        return view("admin.brands.brands-edit", compact('brand'));
    }
    public function brands_update(Request $request)
    {
        $this->brandService->updateBrand($request);
        return redirect()->route('admin.brands')->with('status', 'Brand Berhasil Diupdate!');
    }
    public static function brands_delete($brand_id)
    {
        $brand = Brand::find($brand_id);
        if (File::exists(public_path('uploads/brands') . '/' . $brand->image))   // File::exists(...): Checks if the old image exists in the specified directory.
        {
            File::delete(public_path('uploads/brands') . '/' . $brand->image);   // File::delete(...): Deletes the old image to avoid unused files taking up space.
        }
        $brand->delete();
        return redirect()->route('admin.brands')->with('status', 'Brand Berhasil Dihapus!');
    }

    //kategori
    public function categories(Request $request)
    {
        $categories = Category::query();

        if ($request->filled('name')) {
            $categories->where('name', 'like', '%' . $request->name . '%');
        }

        $categories = $categories->paginate(10);

        return view("admin.categories.categories-home", compact('categories'));
    }
    public function category_add()
    {
        return view("admin.categories.category-add");
    }
    public function category_store(Request $request)
    {
        $this->categoryService->storeCategory($request);
        return redirect()->route('admin.categories')->with('status', 'Kategori Berhasil Ditambahkan');
    }
    public function category_edit($id)
    {
        $category = $this->categoryService->getCategoryById($id);
        return view("admin.categories.category-edit", compact('category'));
    }
    public function category_update(Request $request)
    {
        $this->categoryService->updateCategory($request, $request->id);
        return redirect()->route('admin.categories')->with('status', 'Kategori Berhasil Diupdate');
    }
    public function category_delete($category_id)
    {
        $this->categoryService->deleteCategory($category_id);
        return redirect()->route('admin.categories')->with('status', 'Kategori Berhasil Dihapus');
    }

    //Color
    public function colors()
    {
        $colors = $this->colorService->getAllColors();
        return view("admin.colors.colors-home", compact('colors'));
    }
    public function color_add()
    {
        $data = $this->colorService->getProduct();
        return view('admin.colors.color-add', $data);
    }
    public function color_store(Request $request)
    {
        $this->colorService->storeColor($request);
        return redirect()->route('admin.colors')->with('status', 'Warna Berhasil Ditambahkan');
    }
    public function color_edit($id)
    {
        $color = $this->colorService->getColorById($id);
        return view("admin.colors.color-edit", compact('color'));
    }
    public function color_update(Request $request)
    {
        $this->colorService->updateColor($request, $request->id);
        return redirect()->route('admin.colors')->with('status', 'Warna Berhasil Diupdate');
    }
    public function color_delete($color_id)
    {
        $this->colorService->deleteColor($color_id);
        return redirect()->route('admin.colors')->with('status', 'Warna Berhasil Dihapus');
    }

    //Size
    public function sizes()
    {
        $sizes = $this->sizeService->getAllSizes();
        return view("admin.sizes.sizes-home", compact('sizes'));
    }
    public function size_add()
    {
        $data = $this->sizeService->getProduct();
        return view('admin.sizes.size-add', $data);
    }
    public function size_store(Request $request)
    {
        $this->sizeService->storeSize($request);
        return redirect()->route('admin.sizes')->with('status', 'Warna Berhasil Ditambahkan');
    }
    public function size_edit($id)
    {
        $size = $this->sizeService->getSizeById($id);
        return view("admin.sizes.size-edit", compact('size'));
    }
    public function size_update(Request $request)
    {
        $this->sizeService->updateSize($request, $request->id);
        return redirect()->route('admin.sizes')->with('status', 'Warna Berhasil Diupdate');
    }
    public function size_delete($size_id)
    {
        $this->sizeService->deleteSize($size_id);
        return redirect()->route('admin.sizes')->with('status', 'Warna Berhasil Dihapus');
    }

    //Produk
    public function products(Request $request)
    {
        $products = Product::query();

        if ($request->filled('name')) {
            $products->where('name', 'like', '%' . $request->name . '%');
        }

        $products = $products->paginate(10);

        return view('admin.products.products-home', compact('products'));
    }
    public function product_add()
    {
        $data = $this->productService->getCategoriesAndBrands();
        return view('admin.products.products-add', $data);
    }
    public function product_store(Request $request)
    {
        $this->productService->storeProduct($request);
        return redirect()->route('admin.products')->with('status', 'Produk Berhasil Ditambahkan');
    }
    public function product_edit($id)
    {
        $product = $this->productService->getProductById($id);
        $data = $this->productService->getCategoriesAndBrands();
        // Jika colors dan sizes bertipe JSON array of object
        $product->colors = collect(json_decode($product->colors))->pluck('name')->toArray();
        $product->sizes = collect(json_decode($product->sizes))->pluck('name')->toArray();
        return view("admin.products.product-edit", compact('product') + $data);
    }
    public function product_update(Request $request)
    {
        $this->productService->updateProduct($request, $request->id);
        return redirect()->route('admin.products')->with('status', 'Produk Berhasil Diupdate');
    }
    public function product_delete($id)
    {
        $this->productService->deleteProduct($id);
        return redirect()->route("admin.products")->with('status', 'Produk Berhasil Dihapus');
    }

    //kupon
    public function coupons(Request $request)
    {
        $coupons = Coupon::query();

        if ($request->filled('code')) {
            $coupons->where('code', 'like', '%' . $request->code . '%');
        }

        $coupons = $coupons->paginate(10);

        return view('admin.coupons.coupons-home', compact('coupons'));
    }
    public function coupon_add()
    {
        return view('admin.coupons.coupon-add');
    }
    public function coupon_store(Request $request)
    {
        $this->couponService->storeCoupon($request);
        return redirect()->route('admin.coupons')->with('status', 'Kupon Berhasil Ditambahkan!');
    }
    public function coupon_edit($id)
    {
        $coupon = $this->couponService->getCouponById($id);
        return view('admin.coupons.coupon-edit', compact('coupon'));
    }
    public function coupon_update(Request $request)
    {
        $this->couponService->updateCoupon($request);
        return redirect()->route('admin.coupons')->with('status', 'Kupon Berhasil Diupdate!');
    }
    public function coupon_delete($id)
    {
        $this->couponService->deleteCoupon($id);
        return redirect()->route('admin.coupons')->with('status', 'Kupon Berhasil Dihapus!');
    }

    //Order
    public function orders(Request $request)
    {
        $orders = Order::query();

        if ($request->filled('name')) {
            $orders->where('name', 'like', '%' . $request->name . '%');
        }

        $orders = $orders->paginate(10);

        return view('admin.orders.orders-home', compact('orders'));
    }
    public function order_detailsk($order_id)
    {
        $data = $this->orderService->getOrderDetails($order_id);
        return view('admin.orders.order-details', $data);
    }
    public function update_order_status(Request $request)
    {
        $status = $this->orderService->updateOrderStatus($request->order_id, $request->order_status);

        // Jika status dibatalkan, redirect ke WhatsApp
        if ($request->order_status == 'canceled') {
            $order = Order::find($request->order_id);
            $wa_number = $order->user->phone ?? '6287766587729'; // pastikan field phone benar
            $alasan = $request->input('alasan') ?? 'Pesanan Anda dibatalkan oleh admin.';
            $wa_message = urlencode("Halo, pesanan Anda dengan nomor #{$order->id} telah dibatalkan. Alasan: {$alasan}");

            $order->keterangan = $alasan;
            $order->save();

            $wa_url = "https://wa.me/" . preg_replace('/[^0-9]/', '', $wa_number) . "?text={$wa_message}";
            session()->flash('order_canceled', [
                'order_id' => $order->id,
                'alasan' => $alasan // alasan pembatalan dari admin
            ]);
            return view('user.redirect-wa-canceled', compact('wa_url'));
        }


        return back()->with("status", $status);
    }

    //slide
    public function slides(Request $request)
    {
        $slides = Slide::query();

        if ($request->filled('title')) {
            $slides->where('title', 'like', '%' . $request->title . '%');
        }

        $slides = $slides->paginate(10);

        return view('admin.slides.slides-home', compact('slides'));
    }

    public function slide_add()
    {
        return view('admin.slides.slide-add');
    }

    public function slide_store(Request $request)
    {
        $this->slideService->storeSlide($request);
        return redirect()->route('admin.slides')->with("status", "Slide Berhasil Ditambahkan!");
    }

    public function slide_edit($id)
    {
        $slide = $this->slideService->getSlideById($id);
        return view('admin.slides.slide-edit', compact('slide'));
    }

    public function slide_update(Request $request)
    {
        $updated = $this->slideService->updateSlide($request);
        if ($updated) {
            return redirect()->route('admin.slides')->with("status", "Slide Berhasil Diupdate!");
        }
        return redirect()->route('admin.slides')->with("error", "Slide tidak ditemukan!");
    }

    public function slide_delete($id)
    {
        $deleted = $this->slideService->deleteSlide($id);
        if ($deleted) {
            return redirect()->route('admin.slides')->with("status", "Slide Berhasil Dihapus!");
        }
        return redirect()->route('admin.slides')->with("error", "Slide tidak ditemukan!");
    }

    //---------------------------------- Contacts Functions ----------------------------------

    public function contacts(Request $request)
    {
        $contacts = Contact::query();

        if ($request->filled('name')) {
            $contacts->where('name', 'like', '%' . $request->name . '%');
        }

        $contacts = $contacts->paginate(10);

        return view('admin.contact.contact-home', compact('contacts'));
    }

    public function contact_delete($id)
    {
        $this->contactService->deleteContact($id);
        return redirect()->route('admin.contacts')->with("status", "Kontak berhasil dihapus!");
    }

    //--------------------------- Search Functions -----------------------------
    public function search(Request $request)
    {
        $query = $request->input('query');
        $results = Product::where('name', 'LIKE', "%{$query}%")->take(8)->get();
        return response()->json($results);
    }

    public function refunds()
    {
        // Memuat relasi yang benar dari Refund -> OrderItem -> Order -> User
        $orders = $this->orderService->getAllOrders();
        return view('admin.refunds.orders-home', compact('orders'));
    }

    public function updateRefundStatus(Request $request, $id)
    {
        $refund = Refund::findOrFail($id);
        $refund->rstatus = $request->input('rstatus'); // Sesuaikan dengan field di database
        $refund->save();

        return redirect()->back()->with('success', 'Status refund berhasil diperbarui.');
    }

    public function approveRefund(Request $request)
    {
        $orderItem = OrderItem::find($request->order_item_id);
        if ($orderItem) {
            $orderItem->rstatus = 'refunded';
            $orderItem->save();
            return back()->with('status', 'Refund disetujui.');
        }
        return back()->with('status', 'Order item tidak ditemukan.');
    }

    public function declineRefund(Request $request)
    {
        $orderItem = OrderItem::find($request->order_item_id);
        if ($orderItem) {
            $orderItem->rstatus = 'declined';
            $orderItem->save();
            return back()->with('status', 'Refund ditolak.');
        }
        return back()->with('status', 'Order item tidak ditemukan.');
    }


}
