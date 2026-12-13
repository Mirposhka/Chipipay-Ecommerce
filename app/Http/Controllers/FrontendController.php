<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Product;
use App\Models\Category;
use App\Models\PostTag;
use App\Models\PostCategory;
use App\Models\Post;
use App\Models\Brand;
use App\User;
use Auth;
use Session;
use Newsletter;
use Hash;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index(Request $request)
    {
        $role = optional($request->user())->role;
        return redirect()->route($role === 'admin' ? 'admin' : 'user');
    }

    public function home()
    {
        $featured = Product::with('cat_info')
            ->where('status', 'active')
            ->where('is_featured', 1)
            ->orderBy('price', 'DESC')
            ->limit(2)
            ->get();

        $posts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        $banners = Banner::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        $products = Product::with('getReview')->where('status', 'active')->orderBy('id', 'DESC')->limit(8)->get();
        $latest_products = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(6)->get();
        $category = Category::where('status', 'active')->where('is_parent', 1)->orderBy('title', 'ASC')->get();

        return view('frontend.index')
            ->with('featured', $featured)
            ->with('posts', $posts)
            ->with('banners', $banners)
            ->with('product_lists', $products)
            ->with('latest_products', $latest_products)
            ->with('category_lists', $category);
    }

    public function aboutUs()
    {
        return view('frontend.pages.about-us');
    }

    public function contact()
    {
        return view('frontend.pages.contact');
    }

    public function productDetail($slug)
    {
        $product_detail = Product::getProductBySlug($slug);
        abort_if(!$product_detail || $product_detail->status !== 'active', 404);

        return view('frontend.pages.product_detail')->with('product_detail', $product_detail);
    }

    private function buildProductListing(Request $request, int $defaultPerPage)
    {
        $products = Product::with('getReview')->where('status', 'active');

        if ($request->filled('category')) {
            $slugs = array_filter(explode(',', $request->query('category')));
            $catIds = Category::whereIn('slug', $slugs)->pluck('id')->toArray();
            if (!empty($catIds)) {
                $products->whereIn('cat_id', $catIds);
            }
        }

        if ($request->filled('brand')) {
            $slugs = array_filter(explode(',', $request->query('brand')));
            $brandIds = Brand::whereIn('slug', $slugs)->pluck('id')->toArray();
            if (!empty($brandIds)) {
                $products->whereIn('brand_id', $brandIds);
            }
        }

        if ($request->filled('price')) {
            $price = explode('-', $request->query('price'));
            if (count($price) === 2 && is_numeric($price[0]) && is_numeric($price[1])) {
                $products->whereBetween('price', [(float) $price[0], (float) $price[1]]);
            }
        }

        $sortBy = $request->query('sortBy');
        if ($sortBy === 'title') {
            $products->orderBy('title', 'ASC');
        } elseif ($sortBy === 'price') {
            $products->orderBy('price', 'ASC');
        } elseif ($sortBy === 'category') {
            $products->orderBy('cat_id', 'ASC');
        } elseif ($sortBy === 'brand') {
            $products->orderBy('brand_id', 'ASC');
        } else {
            $products->orderBy('id', 'DESC');
        }

        $perPage = (int) $request->query('show', $defaultPerPage);
        if ($perPage < 1 || $perPage > 60) {
            $perPage = $defaultPerPage;
        }

        return $products->paginate($perPage);
    }

    public function productGrids(Request $request)
    {
        $products = $this->buildProductListing($request, 9);
        $recent_products = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        return view('frontend.pages.product-grids')
            ->with('products', $products)
            ->with('recent_products', $recent_products);
    }

    public function productLists(Request $request)
    {
        $products = $this->buildProductListing($request, 6);
        $recent_products = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        return view('frontend.pages.product-lists')
            ->with('products', $products)
            ->with('recent_products', $recent_products);
    }

    public function productFilter(Request $request)
    {
        $params = [];

        if ($request->filled('show')) {
            $params['show'] = $request->input('show');
        }
        if ($request->filled('sortBy')) {
            $params['sortBy'] = $request->input('sortBy');
        }
        if ($request->filled('category')) {
            $categories = (array) $request->input('category');
            $params['category'] = implode(',', array_filter($categories));
        }
        if ($request->filled('brand')) {
            $brands = (array) $request->input('brand');
            $params['brand'] = implode(',', array_filter($brands));
        }
        if ($request->filled('price_range')) {
            $params['price'] = $request->input('price_range');
        }

        $targetRoute = $request->input('view_mode') === 'list' ? 'product-lists' : 'product-grids';
        return redirect()->route($targetRoute, $params);
    }

    public function productSearch(Request $request)
    {
        $term = trim((string) $request->input('search', ''));
        $catSlug = trim((string) $request->input('category', ''));

        $query = Product::with('getReview')->where('status', 'active');

        if ($catSlug !== '') {
            $cat = Category::where('slug', $catSlug)->first();
            if ($cat) {
                $query->where('cat_id', $cat->id);
            }
        }

        if ($term !== '') {
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', '%' . $term . '%')
                    ->orWhere('slug', 'like', '%' . $term . '%')
                    ->orWhere('description', 'like', '%' . $term . '%')
                    ->orWhere('summary', 'like', '%' . $term . '%');
            });
        }

        $products = $query->orderBy('id', 'DESC')->paginate(9);
        $recent_products = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        return view('frontend.pages.product-grids')
            ->with('products', $products)
            ->with('recent_products', $recent_products);
    }

    public function searchSuggest(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        if (mb_strlen($term) < 2) {
            return response()->json([]);
        }

        $query = Product::with('cat_info')
            ->where('status', 'active')
            ->where(function ($q) use ($term) {
                $q->where('title', 'like', '%' . $term . '%')
                    ->orWhere('summary', 'like', '%' . $term . '%');
            });

        if ($request->filled('category')) {
            $catId = Category::where('slug', $request->query('category'))->value('id');
            if ($catId) {
                $query->where('cat_id', $catId);
            }
        }

        $results = $query->orderBy('id', 'DESC')->limit(5)->get()->map(function ($p) {
            $photo = explode(',', (string) $p->photo)[0] ?? '';
            $price = round((float) $p->price * (1 - ((float) ($p->discount ?? 0)) / 100), 2);
            return [
                'title' => $p->title,
                'category' => optional($p->cat_info)->title ?? 'Catalog',
                'price' => '₱' . number_format($price, 2),
                'photo' => $photo,
                'url' => route('product-detail', $p->slug),
            ];
        });

        return response()->json($results);
    }

    public function productBrand(Request $request)
    {
        $brand = Brand::where('slug', $request->slug)->where('status', 'active')->first();
        abort_if(!$brand, 404);

        $products = Product::with('getReview')
            ->where('status', 'active')
            ->where('brand_id', $brand->id)
            ->orderBy('id', 'DESC')
            ->paginate(9);

        $recent_products = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        $view = $request->query('view') === 'list' ? 'frontend.pages.product-lists' : 'frontend.pages.product-grids';

        return view($view)->with('products', $products)->with('recent_products', $recent_products);
    }

    public function productCat(Request $request)
    {
        $category = Category::where('slug', $request->slug)->where('status', 'active')->first();
        abort_if(!$category, 404);

        $products = Product::with('getReview')
            ->where('status', 'active')
            ->where('cat_id', $category->id)
            ->orderBy('id', 'DESC')
            ->paginate(9);

        $recent_products = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        $view = $request->query('view') === 'list' ? 'frontend.pages.product-lists' : 'frontend.pages.product-grids';

        return view($view)->with('products', $products)->with('recent_products', $recent_products);
    }

    public function productSubCat(Request $request)
    {
        $subCategory = Category::where('slug', $request->sub_slug)->where('status', 'active')->first();
        abort_if(!$subCategory, 404);

        $products = Product::with('getReview')
            ->where('status', 'active')
            ->where('child_cat_id', $subCategory->id)
            ->orderBy('id', 'DESC')
            ->paginate(9);

        $recent_products = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        $view = $request->query('view') === 'list' ? 'frontend.pages.product-lists' : 'frontend.pages.product-grids';

        return view($view)->with('products', $products)->with('recent_products', $recent_products);
    }

    public function blog(Request $request)
    {
        $post = Post::with('author_info')->where('status', 'active');

        if ($request->filled('category')) {
            $slugs = array_filter(explode(',', $request->query('category')));
            $catIds = PostCategory::whereIn('slug', $slugs)->pluck('id')->toArray();
            if (!empty($catIds)) {
                $post->whereIn('post_cat_id', $catIds);
            }
        }

        if ($request->filled('tag')) {
            $tags = array_filter(explode(',', $request->query('tag')));
            if (!empty($tags)) {
                $post->where(function ($q) use ($tags) {
                    foreach ($tags as $tag) {
                        $q->orWhere('tags', 'like', '%' . $tag . '%');
                    }
                });
            }
        }

        $perPage = (int) $request->query('show', 9);
        if ($perPage < 1 || $perPage > 50) {
            $perPage = 9;
        }

        $posts = $post->orderBy('id', 'DESC')->paginate($perPage);
        $rcnt_post = Post::with('author_info')->where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        return view('frontend.pages.blog')->with('posts', $posts)->with('recent_posts', $rcnt_post);
    }

    public function blogDetail($slug)
    {
        $post = Post::getPostBySlug($slug);
        abort_if(!$post, 404);

        $rcnt_post = Post::with('author_info')->where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        return view('frontend.pages.blog-detail')->with('post', $post)->with('recent_posts', $rcnt_post);
    }

    public function blogSearch(Request $request)
    {
        $term = trim((string) $request->input('search', ''));
        $rcnt_post = Post::with('author_info')->where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        $query = Post::with('author_info')->where('status', 'active');
        if ($term !== '') {
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', '%' . $term . '%')
                    ->orWhere('quote', 'like', '%' . $term . '%')
                    ->orWhere('summary', 'like', '%' . $term . '%')
                    ->orWhere('description', 'like', '%' . $term . '%')
                    ->orWhere('slug', 'like', '%' . $term . '%');
            });
        }

        $posts = $query->orderBy('id', 'DESC')->paginate(8);
        return view('frontend.pages.blog')->with('posts', $posts)->with('recent_posts', $rcnt_post);
    }

    public function blogFilter(Request $request)
    {
        $params = [];
        if ($request->filled('category')) {
            $params['category'] = implode(',', array_filter((array) $request->input('category')));
        }
        if ($request->filled('tag')) {
            $params['tag'] = implode(',', array_filter((array) $request->input('tag')));
        }

        return redirect()->route('blog', $params);
    }

    public function blogByCategory(Request $request)
    {
        $category = PostCategory::where('slug', $request->slug)->where('status', 'active')->first();
        abort_if(!$category, 404);

        $posts = Post::with('author_info')
            ->where('status', 'active')
            ->where('post_cat_id', $category->id)
            ->orderBy('id', 'DESC')
            ->paginate(9);

        $rcnt_post = Post::with('author_info')->where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        return view('frontend.pages.blog')->with('posts', $posts)->with('recent_posts', $rcnt_post);
    }

    public function blogByTag(Request $request)
    {
        $tag = trim((string) $request->slug);
        $posts = Post::with('author_info')
            ->where('status', 'active')
            ->where('tags', 'like', '%' . $tag . '%')
            ->orderBy('id', 'DESC')
            ->paginate(9);

        $rcnt_post = Post::with('author_info')->where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        return view('frontend.pages.blog')->with('posts', $posts)->with('recent_posts', $rcnt_post);
    }

    // Login
    public function login()
    {
        return view('frontend.pages.login');
    }

    public function loginSubmit(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt(['email' => $validated['email'], 'password' => $validated['password'], 'status' => 'active'], $remember)) {
            $request->session()->regenerate();
            CartController::mergeGuestCartForUser((int) Auth::id());

            $intended = $request->session()->pull('url.intended');
            if (Auth::user()->role === 'admin') {
                $target = ($intended && \Illuminate\Support\Str::contains($intended, '/admin')) ? $intended : route('admin');
                return redirect()->to($target)->with('success', 'Signed in successfully.');
            }

            $target = ($intended && !\Illuminate\Support\Str::contains($intended, '/admin')) ? $intended : route('user');
            return redirect()->to($target)->with('success', 'Signed in successfully.');
        }

        return redirect()->back()
            ->withInput($request->only('email'))
            ->with('error', 'Invalid email or password. Please try again.');
    }

    public function logout(Request $request)
    {
        Session::forget('user');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Signed out successfully.');
    }

    public function register()
    {
        return view('frontend.pages.register');
    }

    public function registerSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'string|required|min:2|max:100',
            'email' => 'email|required|unique:users,email|max:150',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = $this->create($validated);

        if ($user) {
            Auth::login($user);
            $request->session()->regenerate();
            CartController::mergeGuestCartForUser((int) $user->id);
            return redirect()->intended(route('home'))->with('success', 'Account created. Welcome!');
        }

        return back()->withInput($request->only('name', 'email'))->with('error', 'Registration failed. Please try again.');
    }

    public function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'user',
            'status' => 'active',
        ]);
    }

    public function showResetForm()
    {
        return view('auth.passwords.email');
    }

    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:150',
        ]);

        try {
            if (!Newsletter::isSubscribed($validated['email'])) {
                Newsletter::subscribePending($validated['email']);
                if (Newsletter::lastActionSucceeded()) {
                    return redirect()->back()->with('success', 'Subscribed. Please check your inbox to confirm.');
                }
                return back()->with('error', 'Unable to subscribe right now. Please try again later.');
            }
            return back()->with('error', 'This email is already subscribed.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Newsletter service is currently unavailable.');
        }
    }
}
