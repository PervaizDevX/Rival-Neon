<?php

namespace App\Http\Controllers;

use App\Models\Search;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Artesaos\SEOTools\Facades\JsonLd;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\TwitterCard;

class ProductsController extends Controller
{
    public function index(){
        SEOMeta::setTitle("Buy Eye Catching Custom Neon Signs | Rival Neon");
        SEOMeta::setDescription("Buy artistic anime, wedding, bedroom, business, special event related custom neon signs with local power adaptor and 2 years warrenty");
        SEOMeta::setCanonical("https://Rivalneon.com/products");
        SEOMeta::setRobots("index, follow");
        SEOMeta::addMeta("apple-mobile-web-app-title", "RivalNeon");
        SEOMeta::addMeta("application-name", "RivalNeon");

        OpenGraph::setTitle("Buy Eye Catching Custom Neon Signs | Rival Neon");
        OpenGraph::setDescription("Buy artistic anime, wedding, bedroom, business, special event related custom neon signs with local power adaptor and 2 years warrenty"); 
        OpenGraph::setUrl("https://Rivalneon.com/products");
        OpenGraph::addProperty("type", "website");
        OpenGraph::addProperty("locale", "eu");
        OpenGraph::addImage("https://Rivalneon.com/assets/seo/listing-2.png");
        OpenGraph::addImage("https://Rivalneon.com/assets/seo/listing-1.png", ["height" => 400, "width" => 760]);

        TwitterCard::setTitle("Buy Eye Catching Custom Neon Signs | Rival Neon");
        TwitterCard::setSite("@Rivalneon");
        TwitterCard::setImage("https://Rivalneon.com/assets/seo/listing-2.png");
        TwitterCard::setDescription("Buy artistic anime, wedding, bedroom, business, special event related custom neon signs with local power adaptor and 2 years warrenty");

        JsonLd::setTitle("Buy Eye Catching Custom Neon Signs | Rival Neon");
        JsonLd::setDescription("Buy artistic anime, wedding, bedroom, business, special event related custom neon signs with local power adaptor and 2 years warrenty");
        JsonLd::addImage("https://Rivalneon.com/assets/seo/listing-2.png");
        JsonLd::setType("WebSite");
        JsonLd::addImage("https://Rivalneon.com/assets/seo/listing-1.png", ["height" => 400, "width" => 760]);

        return view('products', [
            'products' => Product::latest()->with('categories')->where('is_active', true)->where('is_lead', false)->get(),
            'discount' => DB::table('discounts')->latest()->first()
        ]);
    }
    public function search(Request $request){
        $this->validate($request, [
            'search' => 'required|max:255'
        ]);
        $result = Product::where('is_active', true)->where('is_lead', false)
            ->where(function($query) use ($request) {
                $query->orWhere('name', 'LIKE', '%'.$request->search.'%')
                    ->orWhere('description', 'LIKE', '%'.$request->search.'%');
            })
            ->latest()
            ->get();
        Search::create([
            'search' => $request->search
        ]);
        SEOMeta::setTitle("Search Eye Catching Custom Neon Signs | Rival Neon");
        SEOMeta::setDescription("Buy artistic anime, wedding, bedroom, business, special event related custom neon signs with local power adaptor and 2 years warrenty");
        SEOMeta::setCanonical("https://Rivalneon.com/products");
        SEOMeta::setRobots("index, follow");
        SEOMeta::addMeta("apple-mobile-web-app-title", "RivalNeon");
        SEOMeta::addMeta("application-name", "RivalNeon");

        OpenGraph::setTitle("Search Eye Catching Custom Neon Signs | Rival Neon");
        OpenGraph::setDescription("Buy artistic anime, wedding, bedroom, business, special event related custom neon signs with local power adaptor and 2 years warrenty."); 
        OpenGraph::setUrl("https://Rivalneon.com/products");
        OpenGraph::addProperty("type", "website");
        OpenGraph::addProperty("locale", "eu");
        OpenGraph::addImage("https://Rivalneon.com/assets/seo/listing-2.png");
        OpenGraph::addImage("https://Rivalneon.com/assets/seo/listing-1.png", ["height" => 400, "width" => 760]);

        TwitterCard::setTitle("Search Eye Catching Custom Neon Signs | Rival Neon");
        TwitterCard::setSite("@Rivalneon");
        TwitterCard::setImage("https://Rivalneon.com/assets/seo/listing-2.png");
        TwitterCard::setDescription("Buy artistic anime, wedding, bedroom, business, special event related custom neon signs with local power adaptor and 2 years warrenty.");

        JsonLd::setTitle("Search Eye Catching Custom Neon Signs | Rival Neon");
        JsonLd::setDescription("Buy artistic anime, wedding, bedroom, business, special event related custom neon signs with local power adaptor and 2 years warrenty.");
        JsonLd::addImage("https://Rivalneon.com/assets/seo/listing-2.png");
        JsonLd::setType("WebSite");
        JsonLd::addImage("https://Rivalneon.com/assets/seo/listing-1.png", ["height" => 400, "width" => 760]);
        return view('products', [
            'products' => $result,
            'discount' => DB::table('discounts')->latest()->first()
        ]);
    }
    public function category(Category $category){
        SEOMeta::setTitle("Eye Cathing Neon Signs Categories | RivalNeon");
        SEOMeta::setDescription("Buy artistic anime, wedding, bedroom, business, love, cartoon, artwork neon signs with 2 years warrenty and free shipping");
        SEOMeta::setCanonical("https://Rivalneon.com/products");
        SEOMeta::setRobots("index, follow");
        SEOMeta::addMeta("apple-mobile-web-app-title", "RivalNeon");
        SEOMeta::addMeta("application-name", "RivalNeon");

        OpenGraph::setTitle("Eye Cathing Neon Signs Categories | RivalNeon");
        OpenGraph::setDescription("Buy artistic anime, wedding, bedroom, business, love, cartoon, artwork neon signs with 2 years warrenty and free shipping"); 
        OpenGraph::setUrl("https://Rivalneon.com/products");
        OpenGraph::addProperty("type", "website");
        OpenGraph::addProperty("locale", "eu");
        OpenGraph::addImage("https://Rivalneon.com/assets/seo/category-2.png");
        OpenGraph::addImage("https://Rivalneon.com/assets/seo/category-1.png", ["height" => 400, "width" => 760]);

        TwitterCard::setTitle("Eye Cathing Neon Signs Categories | RivalNeon");
        TwitterCard::setSite("@Rivalneon");
        TwitterCard::setImage("https://Rivalneon.com/assets/seo/category-2.png");
        TwitterCard::setDescription("Buy artistic anime, wedding, bedroom, business, love, cartoon, artwork neon signs with 2 years warrenty and free shipping");

        JsonLd::setTitle("Eye Cathing Neon Signs Categories | RivalNeon");
        JsonLd::setDescription("Buy artistic anime, wedding, bedroom, business, love, cartoon, artwork neon signs with 2 years warrenty and free shipping");
        JsonLd::addImage("https://Rivalneon.com/assets/seo/category-2.png");
        JsonLd::setType("WebSite");
        JsonLd::addImage("https://Rivalneon.com/assets/seo/category-1.png", ["height" => 400, "width" => 760]);

        return view('products', [
            'products' => $category->products,
            'discount' => DB::table('discounts')->latest()->first()
        ]);
    }
};