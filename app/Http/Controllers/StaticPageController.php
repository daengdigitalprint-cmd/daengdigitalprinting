<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class StaticPageController extends Controller
{
    /**
     * Show About Us page
     */
    public function aboutUs(): Response
    {
        return Inertia::render('StaticPages/AboutUs');
    }

    /**
     * Show How to Order page
     */
    public function howToOrder(): Response
    {
        return Inertia::render('StaticPages/HowToOrder');
    }

    /**
     * Show Shipping page
     */
    public function shipping(): Response
    {
        return Inertia::render('StaticPages/Shipping');
    }

    /**
     * Show FAQs page
     */
    public function faqs(): Response
    {
        return Inertia::render('StaticPages/FAQs');
    }

    /**
     * Show Privacy Policy page
     */
    public function privacyPolicy(): Response
    {
        return Inertia::render('StaticPages/PrivacyPolicy');
    }
}