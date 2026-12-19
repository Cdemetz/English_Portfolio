{{-- Frame shared by every page: <head>, background, header, footer and script --}}
@props(['title', 'description'])
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="{{ $description }}">
  <title>{{ $title }}</title>
  <link rel="icon" type="image/png" href="/assets/img/favicon.png">
  {{-- @versioned adds the date of the file to its address (see AppServiceProvider) --}}
  <link rel="stylesheet" href="@versioned('assets/css/variables.css')">
  <link rel="stylesheet" href="@versioned('assets/css/base.css')">
  <link rel="stylesheet" href="@versioned('assets/css/components.css')">
</head>

<body>

  <!-- Decorative background: soft blurred blobs drifting behind the whole site (pure CSS) -->
  <div class="background-blobs" aria-hidden="true">
    <span class="blob blob-main"></span>
    <span class="blob blob-second"></span>
  </div>

  <x-site-header />

  <main>
    {{ $slot }}
  </main>

  <x-site-footer />

  <script src="@versioned('assets/js/main.js')"></script>
</body>

</html>
