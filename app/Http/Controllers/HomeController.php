<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Artesaos\SEOTools\Facades\JsonLd;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\TwitterCard;

class HomeController extends Controller
{
    public function index(){
        SEOMeta::setTitle("Buy Custom Neon Signs | RivalNeon");
        SEOMeta::setCanonical("https://Rivalneon.com");
        SEOMeta::setRobots("index, follow");
        SEOMeta::addMeta("apple-mobile-web-app-title", "RivalNeon");
        SEOMeta::addMeta("application-name", "RivalNeon");

        OpenGraph::setTitle("Buy Custom Neon Signs | RivalNeon");
        OpenGraph::setUrl("https://Rivalneon.com");
        OpenGraph::addProperty("type", "website");
        OpenGraph::addProperty("locale", "eu");
        OpenGraph::addImage("https://Rivalneon.com/assets/seo/home-2.png");
        OpenGraph::addImage("https://Rivalneon.com/assets/seo/home-1.png", ["height" => 400, "width" => 760]);

        TwitterCard::setTitle("Buy Custom Neon Signs | RivalNeon");
        TwitterCard::setSite("@Rivalneon");
        TwitterCard::setImage("https://Rivalneon.com/assets/seo/home-2.png");

        JsonLd::setTitle("Buy Custom Neon Signs | RivalNeon");
        JsonLd::addImage("https://Rivalneon.com/assets/seo/home-2.png");
        JsonLd::setType("WebSite");
        JsonLd::addImage("https://Rivalneon.com/assets/seo/home-1.png", ["height" => 400, "width" => 760]);

        return view("home");
    }
}