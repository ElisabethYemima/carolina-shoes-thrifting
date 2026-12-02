<?php
namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\BrandService;
use App\Services\CategoryService;
use App\Services\ContactService;
use App\Services\CouponService;
use App\Services\OrderService;
use App\Services\ProductService;
use App\Services\SlideService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Laravel\Facades\Image;

class AdminController extends Controller
{
    protected $brandService;
    protected $categoryService;
    protected $productService;
    protected $couponService;
    protected $orderService;
    protected $slideService;
    protected $contactService;
    public function __construct(
        BrandService $brandService,
        CategoryService $categoryService,
        ProductService $productService,
        CouponService $couponService,
        OrderService $orderService,
        SlideService $slideService,
        ContactService $contactService,
    ) {
        $this->brandService    = $brandService;
        $this->categoryService = $categoryService;
        $this->productService  = $productService;
        $this->couponService   = $couponService;
        $this->orderService    = $orderService;
        $this->slideService    = $slideService;
        $this->contactService  = $contactService;
    }

    //---------------------- Index --------------------------
    public function index()
    {
        $orders         = Order::orderBy('created_at', 'DESC')->get()->take(5);
        $dashboardDatas = DB::select("Select sum(total) As TotalAmount,
                                        sum(if(status='ordered',total,0)) As TotalOrderedAmount,
                                        sum(if(status='delivered',total,0)) As TotalDeliveredAmount,
                                        sum(if(status='canceled',total,0)) As TotalCanceledAmount,
                                        Count(*) As Total,
                                        sum(if(status='ordered',1,0)) As TotalOrdered,
                                        sum(if(status='delivered',1,0)) As TotalDelivered,
                                        sum(if(status='canceled',1,0)) As TotalCanceled
                                        From orders
                                    ");
        $monthlyDatas = DB::select("SELECT M.id As MonthNo, M.name As MonthName,
                                    IFNULL(D.TotalAmount,0) As TotalAmount,
                                    IFNULL(D.TotalOrderedAmount,0) As TotalOrderedAmount,
                                    IFNULL(D.TotalDeliveredAmount,0) As TotalDeliveredAmount,
                                    IFNULL(D.TotalCanceledAmount,0) As TotalCanceledAmount FROM month_names M
                                    LEFT JOIN (Select DATE_FORMAT(created_at, '%b') As MonthName,
                                    MONTH(created_at) As MonthNo,
                                    sum(total) As TotalAmount,
                                    sum(if(status='ordered',total,0)) As TotalOrderedAmount,
                                    sum(if(status='delivered',total,0)) As TotalDeliveredAmount,
                                    sum(if(status='canceled',total,0)) As TotalCanceledAmount
                                    From orders WHERE YEAR(created_at)=YEAR(NOW()) GROUP BY YEAR(created_at), MONTH(created_at) , DATE_FORMAT(created_at, '%b')
                                    Order By MONTH(created_at)) D On D.MonthNo=M.id");

        $AmountM          = implode(',', collect($monthlyDatas)->pluck('TotalAmount')->toArray());
        $OrderedAmountM   = implode(',', collect($monthlyDatas)->pluck('TotalOrderedAmount')->toArray());
        $DeliveredAmountM = implode(',', collect($monthlyDatas)->pluck('TotalDeliveredAmount')->toArray());
        $CanceledAmountM  = implode(',', collect($monthlyDatas)->pluck('TotalCanceledAmount')->toArray());

        $TotalAmount          = collect($monthlyDatas)->sum('TotalAmount');
        $TotalOrderedAmount   = collect($monthlyDatas)->sum('TotalOrderedAmount');
        $TotalDeliveredAmount = collect($monthlyDatas)->sum('TotalDeliveredAmount');
        $TotalCanceledAmount  = collect($monthlyDatas)->sum('TotalCanceledAmount');

        return view("admin.index", compact('orders', 'dashboardDatas', 'AmountM', 'OrderedAmountM', 'DeliveredAmountM', 'CanceledAmountM', 'TotalAmount', 'TotalOrderedAmount', 'TotalDeliveredAmount', 'TotalCanceledAmount'));

        //Purpose of index Method : Shows the main admin page.
    }

    //--------------------- Brands Functions -----------------
    public function brands()
    {
        $brands = $this->brandService->getAllBrands();
        return view("admin.brands.brands-home", compact("brands"));
    }
    public function add_brands()
    {
        return view("admin.brands.brands-add");
    }
    public function brands_store(Request $request)
    {
        $this->brandService->storeBrand($request);
        return redirect()->route('admin.brands')->with('status', 'Brand added successfully!');
    }
    public function brands_edit($brand_id)
    {
        $brand = $this->brandService->getBrandById($brand_id);
        return view("admin.brands.brands-edit", compact('brand'));
    }
    public function brands_update(Request $request)
    {
        $this->brandService->updateBrand($request);
        return redirect()->route('admin.brands')->with('status', 'Brand updated successfully!');
    }
    public static function brands_delete($brand_id)
    {
        $brand = Brand::find($brand_id);
        if (File::exists(public_path('uploads/brands') . '/' . $brand->image)); // File::exists(...): Checks if the old image exists in the specified directory.
        {
            File::delete(public_path('uploads/brands') . '/' . $brand->image); // File::delete(...): Deletes the old image to avoid unused files taking up space.
        }
        $brand->delete();
        return redirect()->route('admin.brands')->with('status', 'Brand has been Deleted successfully!');
    }

    //------------------- Categories Functions -----------------------
    public function categories()
    {
        $categories = $this->categoryService->getAllCategories();
        return view("admin.categories.categories-home", compact('categories'));
    }
    public function category_add()
    {
        return view("admin.categories.category-add");
    }
    public function category_store(Request $request)
    {
        $this->categoryService->storeCategory($request);
        return redirect()->route('admin.categories')->with('status', 'Category added successfully');
    }
    public function category_edit($id)
    {
        $category = $this->categoryService->getCategoryById($id);
        return view("admin.categories.category-edit", compact('category'));
    }
    public function category_update(Request $request)
    {
        $this->categoryService->updateCategory($request, $request->id);
        return redirect()->route('admin.categories')->with('status', 'Category updated successfully');
    }
    public function category_delete($category_id)
    {
        $this->categoryService->deleteCategory($category_id);
        return redirect()->route('admin.categories')->with('status', 'Category deleted successfully');
    }

    //-------------------- Products Functions -------------------------
    public function products()
    {
        $products = $this->productService->getAllProducts();
        return view("admin.products.products-home", compact('products'));
    }
    public function product_add()
    {
        $data = $this->productService->getCategoriesAndBrands();
        return view('admin.products.products-add', $data);
    }
    public function product_store(Request $request)
    {
        $this->productService->storeProduct($request);
        return redirect()->route('admin.products')->with('status', 'Product has been added successfully');
    }
    public function product_edit($id)
    {
        $product = $this->productService->getProductById($id);
        $data    = $this->productService->getCategoriesAndBrands();
        return view("admin.products.product-edit", compact('product') + $data);
    }
    public function product_update(Request $request)
    {
        $this->productService->updateProduct($request, $request->id);
        return redirect()->route('admin.products')->with('status', 'Product has been updated successfully');
    }
    public function product_delete($id)
    {
        $this->productService->deleteProduct($id);
        return redirect()->route("admin.products")->with('status', 'Product has been deleted successfully');
    }

    //---------------------------- Coupons Functions --------------------
    public function coupons()
    {
        $coupons = $this->couponService->getAllCoupons();
        return view('admin.coupons.coupons-home', compact('coupons'));
    }
    public function coupon_add()
    {
        return view('admin.coupons.coupon-add');
    }
    public function coupon_store(Request $request)
    {
        $this->couponService->storeCoupon($request);
        return redirect()->route('admin.coupons')->with('status', 'Coupon has been added successfully!');
    }
    public function coupon_edit($id)
    {
        $coupon = $this->couponService->getCouponById($id);
        return view('admin.coupons.coupon-edit', compact('coupon'));
    }
    public function coupon_update(Request $request)
    {
        $this->couponService->updateCoupon($request);
        return redirect()->route('admin.coupons')->with('status', 'Coupon has been updated successfully!');
    }
    public function coupon_delete($id)
    {
        $this->couponService->deleteCoupon($id);
        return redirect()->route('admin.coupons')->with('status', 'Coupon has been deleted successfully!');
    }

    //------------------------------ Orders Functions ------------------------
    public function orders()
    {
        $orders = $this->orderService->getAllOrders();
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
        return back()->with("status", $status);
    }
    public function order_tracking(Request $request)
    {
        $query = Order::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('tracking_number', 'like', "%{$search}%");
            });
        }

        $orders = $query->orderBy('created_at', 'DESC')->paginate(12)->withQueryString();

        return view('admin.orders.order-tracking', compact('orders'));
    }

    public function update_order_tracking(Request $request, $order_id)
    {
        $request->validate([
            'courier'         => 'nullable|string|max:50',
            'tracking_number' => 'nullable|string|max:100',
        ]);

        $order                  = Order::findOrFail($order_id);
        $order->courier         = $request->courier;
        $order->tracking_number = $request->tracking_number;
        $order->save();

        return back()->with('success', 'Order tracking updated successfully!');
    }

    //-------------------------------------- Slides Functions -----------------------------------
    public function slides()
    {
        $slides = $this->slideService->getAllSlides();
        return view('admin.slides.slides-home', compact('slides'));
    }

    public function slide_add()
    {
        return view('admin.slides.slide-add');
    }

    public function slide_store(Request $request)
    {
        $this->slideService->storeSlide($request);
        return redirect()->route('admin.slides')->with("status", "Slide added successfully!");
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
            return redirect()->route('admin.slides')->with("status", "Slide updated successfully!");
        }
        return redirect()->route('admin.slides')->with("error", "Slide not found!");
    }

    public function slide_delete($id)
    {
        $deleted = $this->slideService->deleteSlide($id);
        if ($deleted) {
            return redirect()->route('admin.slides')->with("status", "Slide deleted successfully!");
        }
        return redirect()->route('admin.slides')->with("error", "Slide not found!");
    }

    //---------------------------------- Contacts Functions ----------------------------------

    public function contacts()
    {
        $contacts = $this->contactService->getAllContacts();
        return view('admin.contact.contact-home', compact('contacts'));
    }

    public function contact_delete($id)
    {
        $this->contactService->deleteContact($id);
        return redirect()->route('admin.contacts')->with("status", "Contact deleted successfully!");
    }

    //--------------------------- Search Functions -----------------------------
    public function search(Request $request)
    {
        $query = strtolower(trim($request->input('query')));

        // Daftar menu sidebar admin
        $menus = [
            ['name' => 'Dashboard', 'url' => route('admin.index')],
            ['name' => 'Products', 'url' => route('admin.products')],
            ['name' => 'Add Product', 'url' => route('admin.product.add')],
            ['name' => 'Brand', 'url' => route('admin.brands')],
            ['name' => 'Category', 'url' => route('admin.categories')],
            ['name' => 'Order', 'url' => route('admin.orders')],
            ['name' => 'Slides', 'url' => route('admin.slides')],
            ['name' => 'Coupons', 'url' => route('admin.coupons')],
            ['name' => 'Contacts', 'url' => route('admin.contacts')],
            ['name' => 'User', 'url' => route('admin.users')],
        ];

        // Cari menu yang cocok
        $matchedMenus = array_values(array_filter($menus, function ($menu) use ($query) {
            return str_contains(strtolower($menu['name']), $query);
        }));

        // Jika request berasal dari tombol Enter (bukan AJAX)
        if (! $request->ajax()) {
            if (count($matchedMenus) > 0) {
                return redirect($matchedMenus[0]['url']);
            }
            return redirect()->route('admin.products');
        }

        // Jika request berasal dari ketikan live (AJAX)
        $products = Product::where('name', 'LIKE', "%{$query}%")
            ->orWhere('SKU', 'LIKE', "%{$query}%")
            ->take(5)
            ->get();

        return response()->json([
            'menus'    => $matchedMenus,
            'products' => $products,
        ]);
    }

    //--------------------------- Users Functions -----------------------------
    public function users(Request $request)
    {
        $query = User::withCount('orders')->orderBy('id', 'DESC');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(10)->withQueryString();

        return view('admin.user.user-home', compact('users')); // Sesuaikan ke user-home
    }

    public function addUser()
    {
        return view('admin.user.user-add'); // Sesuaikan ke user-add
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);

        return view('admin.user.user-edit', compact('user')); // Sesuaikan ke user-edit
    }

    // 1. Halaman Profil Admin
    public function account()
    {
        $user = Auth::user();
        return view('admin.account', compact('user'));
    }

    public function updateAccount(Request $request)
    {
        $user = \App\Models\User::findOrFail(Auth::id());

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'mobile'   => 'nullable|string|max:20',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->name   = $request->name;
        $user->email  = $request->email;
        $user->mobile = $request->mobile;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('status', 'Profil admin berhasil diperbarui!');
    }

// 2. Halaman Taskboard (Ringkasan tugas operasional dari data asli)
    public function taskboard()
    {
        $pendingOrders    = \App\Models\Order::where('status', 'ordered')->count();
        $unreadContacts   = \App\Models\Contact::count();
        $lowStockProducts = \App\Models\Product::where('quantity', '<=', 1)->count();

        return view('admin.taskboard', compact('pendingOrders', 'unreadContacts', 'lowStockProducts'));
    }

// 3. Halaman Support
    public function support()
    {
        return view('admin.support');
    }
}
