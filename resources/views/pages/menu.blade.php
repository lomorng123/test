@extends('master')
@section('title', 'Menu')
<style>
    .cart-box {
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 50%, #6dd5ed 100%);
        border-radius: 20px;
        /* more rounded */
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15),
            /* soft outer shadow */
            inset 0 0 10px rgba(255, 255, 255, 0.05);
        /* subtle inner glow */
        padding: 25px;
        color: #fff;
        transition: transform 0.4s ease, box-shadow 0.4s ease, background 0.4s ease;
        backdrop-filter: blur(2px);
        /* soft glass effect */
    }

    .cart-box:hover {
        transform: translateY(-7px);
        /* smoother lift */
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25),
            inset 0 0 15px rgba(255, 255, 255, 0.1);
        background: linear-gradient(135deg, #7b1fc5 0%, #3399ff 50%, #77e0f0 100%);
        /* subtle hover gradient */
    }

    .category-filters a {
        display: inline-block;
        margin-right: 15px;
        padding: 6px 15px;
        border-radius: 20px;
        background-color: #f0f0f0;
        color: #333;
        text-decoration: none;
        transition: all 0.3s;
        font-weight: 500;
    }

    .category-filters a:hover,
    .category-filters a.active {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: #fff;
    }

    .search-input {
        border-radius: 25px;
        padding: 10px 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: box-shadow 0.3s;
    }

    .search-input:focus {
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        outline: none;
    }
</style>
@section('content')
    <div class="container-fluid">
        <div class="row justify-content-between mb-5 align-items-center">
            <!-- Category Filters -->
            <div class="col-md-6 mb-2 mb-md-0">
                <div class="category-filters">
                    <a href="#" class="filter-link active">All</a>
                    <a href="#" class="filter-link">As</a>
                    <a href="#" class="filter-link">Blue</a>
                    <a href="#" class="filter-link">Light</a>
                </div>
            </div>

            <!-- Search Input -->
            <div class="col-md-4">
                <input type="text" class="form-control search-input" placeholder="Search...">
            </div>
        </div>
        <div class="row g-4">
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
            <!-- Card 1 -->
            <div class="col-md-4 col-sm-12">
                <div class="card cart-box rounded-4">
                    <img src="{{ asset('images/Americano-min-300x300-removebg-preview.png') }}"
                        class="card-img-top img-fluid" alt="Sample Image">
                    <div class="card-body text-center">
                        <h1 class="card-title text-center">Card Title</h1>
                        <a href="#" class="btn btn-primary px-5 py-2">ADD TO CARD</a>
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection
