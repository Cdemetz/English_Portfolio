<?php

use Illuminate\Support\Facades\Route;

// One route per page of config/site.php: "about" shows resources/views/pages/about.blade.php.
// Cache: the browser keeps the page but asks each time if it has changed ("etag").
Route::middleware('cache.headers:no_cache;etag')->group(function () {
    foreach (config('site.pages') as $name => $page) {
        Route::view($page['url'], "pages.$name")->name($name);
    }
});

// Addresses of the first version of the site (about.html...): links already
// shared or known by search engines keep working
Route::permanentRedirect('/index.html', '/');
foreach (['about', 'experience', 'work', 'interests', 'contact'] as $name) {
    Route::permanentRedirect("/$name.html", "/$name");
}
