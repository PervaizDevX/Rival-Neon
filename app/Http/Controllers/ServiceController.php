<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Artesaos\SEOTools\Facades\JsonLd;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\TwitterCard;

class ServiceController extends Controller
{
    public function terms(){
        SEOMeta::setTitle("Rival Neon Terms of service");
        SEOMeta::setCanonical("https://Rivalneon.com/terms-of-service");
        SEOMeta::setRobots("index, follow");
        SEOMeta::addMeta("apple-mobile-web-app-title", "RivalNeon");
        SEOMeta::addMeta("application-name", "RivalNeon");

        OpenGraph::setTitle("Rival Neon Terms of service");
        OpenGraph::setUrl("https://Rivalneon.com/terms-of-service");
        OpenGraph::addProperty("type", "website");
        OpenGraph::addProperty("locale", "eu");
        OpenGraph::addImage("https://Rivalneon.com/assets/seo/home-2.png");
        OpenGraph::addImage("https://Rivalneon.com/assets/seo/home-1.png", ["height" => 400, "width" => 760]);

        TwitterCard::setTitle("Rival Neon Terms of service");
        TwitterCard::setSite("@Rivalneon");
        TwitterCard::setImage("https://Rivalneon.com/assets/seo/home-2.png");

        JsonLd::setTitle("Rival Neon Terms of service");
        JsonLd::addImage("https://Rivalneon.com/assets/seo/home-2.png");
        JsonLd::setType("WebSite");
        JsonLd::addImage("https://Rivalneon.com/assets/seo/home-1.png", ["height" => 400, "width" => 760]);
        return view('terms-of-service');
    }

    public function privacy(){
        SEOMeta::setTitle("Rival Neon Privacy Policy");
        SEOMeta::setCanonical("https://Rivalneon.com/privacy-policy");
        SEOMeta::setRobots("index, follow");
        SEOMeta::addMeta("apple-mobile-web-app-title", "RivalNeon");
        SEOMeta::addMeta("application-name", "RivalNeon");

        OpenGraph::setTitle("Rival Neon Privacy Policy");
        OpenGraph::setUrl("https://Rivalneon.com/privacy-policy");
        OpenGraph::addProperty("type", "website");
        OpenGraph::addProperty("locale", "eu");
        OpenGraph::addImage("https://Rivalneon.com/assets/seo/home-2.png");
        OpenGraph::addImage("https://Rivalneon.com/assets/seo/home-1.png", ["height" => 400, "width" => 760]);

        TwitterCard::setTitle("Rival Neon Privacy Policy");
        TwitterCard::setSite("@Rivalneon");
        TwitterCard::setImage("https://Rivalneon.com/assets/seo/home-2.png");

        JsonLd::setTitle("Rival Neon Privacy Policy");
        JsonLd::addImage("https://Rivalneon.com/assets/seo/home-2.png");
        JsonLd::setType("WebSite");
        JsonLd::addImage("https://Rivalneon.com/assets/seo/home-1.png", ["height" => 400, "width" => 760]);
        return view('privacy-policy');
    }

    public function return(){
        SEOMeta::setTitle("Rival Neon Return Policy");
        SEOMeta::setCanonical("https://Rivalneon.com/return-policy");
        SEOMeta::setRobots("index, follow");
        SEOMeta::addMeta("apple-mobile-web-app-title", "RivalNeon");
        SEOMeta::addMeta("application-name", "RivalNeon");

        OpenGraph::setTitle("Rival Neon Return Policy");
        OpenGraph::setUrl("https://Rivalneon.com/return-policy");
        OpenGraph::addProperty("type", "website");
        OpenGraph::addProperty("locale", "eu");
        OpenGraph::addImage("https://Rivalneon.com/assets/seo/home-2.png");
        OpenGraph::addImage("https://Rivalneon.com/assets/seo/home-1.png", ["height" => 400, "width" => 760]);

        TwitterCard::setTitle("Rival Neon Return Policy");
        TwitterCard::setSite("@Rivalneon");
        TwitterCard::setImage("https://Rivalneon.com/assets/seo/home-2.png");

        JsonLd::setTitle("Rival Neon Return Policy");
        JsonLd::addImage("https://Rivalneon.com/assets/seo/home-2.png");
        JsonLd::setType("WebSite");
        JsonLd::addImage("https://Rivalneon.com/assets/seo/home-1.png", ["height" => 400, "width" => 760]);
        return view('return-policy');
    }


    public function dmca(){
        SEOMeta::setTitle("Rival Neon DMCA Protection Policy");
        SEOMeta::setCanonical("https://Rivalneon.com/dmca-policy");
        SEOMeta::setRobots("index, follow");
        SEOMeta::addMeta("apple-mobile-web-app-title", "RivalNeon");
        SEOMeta::addMeta("application-name", "RivalNeon");

        OpenGraph::setTitle("Rival Neon DMCA Protection Policy");
        OpenGraph::setUrl("https://Rivalneon.com/dmca-policy");
        OpenGraph::addProperty("type", "website");
        OpenGraph::addProperty("locale", "eu");
        OpenGraph::addImage("https://Rivalneon.com/assets/seo/home-2.png");
        OpenGraph::addImage("https://Rivalneon.com/assets/seo/home-1.png", ["height" => 400, "width" => 760]);

        TwitterCard::setTitle("Rival Neon DMCA Protection Policy");
        TwitterCard::setSite("@Rivalneon");
        TwitterCard::setImage("https://Rivalneon.com/assets/seo/home-2.png");

        JsonLd::setTitle("Rival Neon DMCA Protection Policy");
        JsonLd::addImage("https://Rivalneon.com/assets/seo/home-2.png");
        JsonLd::setType("WebSite");
        JsonLd::addImage("https://Rivalneon.com/assets/seo/home-1.png", ["height" => 400, "width" => 760]);
        return view('dmca');
    }
}