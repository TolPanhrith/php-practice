<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Grid</title>

  <style>
    /* Global Reset & Styling */
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      background-color: #f8fafc;
      color: #1e293b;
      line-height: 1.5;
    }

    .container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 28px;
      max-width: 1280px;
      margin: 0 auto;
      padding: 40px 20px;
    }

    /* Product Card Styling */
    .card {
      background: #ffffff;
      border-radius: 16px;
      border: 1px solid #e2e8f0;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      position: relative;
      transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 24px -4px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.03);
      border-color: #cbd5e1;
    }

    /* Image Wrapper & Zoom Effect */
    .card .img-wrapper {
      position: relative;
      width: 100%;
      height: 240px;
      overflow: hidden;
      background-color: #f1f5f9;
    }

    .card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .card:hover img {
      transform: scale(1.05);
    }

    /* Card Body */
    .card .info {
      padding: 20px;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }

    .card .title-link {
      text-decoration: none;
      color: inherit;
    }

    .card .title {
      font-size: 1.1rem;
      font-weight: 600;
      color: #0f172a;
      margin-bottom: 12px;
      line-height: 1.4;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      transition: color 0.2s ease;
    }

    .card .title-link:hover .title {
      color: #2563eb;
    }

    /* Price & Action Row */
    .card .card-footer {
      margin-top: auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-top: 12px;
    }

    .card .price {
      font-size: 1.25rem;
      font-weight: 700;
      color: #0f172a;
    }

    .card .btn-action {
      background-color: #f1f5f9;
      color: #0f172a;
      border: none;
      padding: 8px 14px;
      border-radius: 8px;
      font-size: 0.875rem;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      transition: background-color 0.2s ease, color 0.2s ease;
    }

    .card .btn-action:hover {
      background-color: #2563eb;
      color: #ffffff;
    }

    /* Optional Badge Component */
    .card .badge {
      position: absolute;
      top: 12px;
      left: 12px;
      background: rgba(253, 0, 0, 0.75);
      backdrop-filter: blur(4px);
      color: #fffefe;
      font-size: 0.75rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      padding: 4px 10px;
      border-radius: 20px;
      z-index: 2;
    }
  </style>
</head>

<body>

@extends('Navbar')

@section('content')

<div class="container">
  @foreach ($products as $p)
    <div class="card">
      <span class="badge">New</span>

      <a href="/detail/{{ $p['id'] }}" class="img-wrapper">
        <img src="{{ $p['img'] }}" alt="{{ $p['title'] }}">
      </a>

      <div class="info">
        <a href="/detail/{{ $p['id'] }}" class="title-link">
          <h2 class="title">{{ $p['title'] }}</h2>
        </a>

        <div class="card-footer">
          <span class="price">${{ number_format($p['price'], 2) }}</span>
          <a href="/detail/{{ $p['id'] }}" class="btn-action">View Item</a>
        </div>
      </div>
    </div>
  @endforeach
</div>

@endsection

</body>
</html>