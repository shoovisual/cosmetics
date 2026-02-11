@extends('layouts.app')

@section('title', 'Bootstrap CSS Test')

@section('content')
<div class="container mt-5">
    <h1 class="text-center mb-4">Bootstrap CSS & JavaScript Test Page</h1>
    
    <!-- Test Bootstrap Buttons -->
    <div class="row mb-4">
        <div class="col-12">
            <h3>Bootstrap Buttons</h3>
            <button type="button" class="btn btn-primary me-2">Primary</button>
            <button type="button" class="btn btn-secondary me-2">Secondary</button>
            <button type="button" class="btn btn-success me-2">Success</button>
            <button type="button" class="btn btn-danger me-2">Danger</button>
            <button type="button" class="btn btn-warning me-2">Warning</button>
            <button type="button" class="btn btn-info me-2">Info</button>
        </div>
    </div>

    <!-- Test Bootstrap Interactive Components -->
    <div class="row mb-4">
        <div class="col-12">
            <h3>Interactive Components</h3>
            
            <!-- Modal Trigger -->
            <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#testModal">
                Launch Modal
            </button>
            
            <!-- Tooltip -->
            <button type="button" class="btn btn-secondary me-2" data-bs-toggle="tooltip" data-bs-placement="top" title="This is a tooltip">
                Hover for Tooltip
            </button>
            
            <!-- Dropdown -->
            <div class="dropdown d-inline-block me-2">
                <button class="btn btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    Dropdown
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">Action</a></li>
                    <li><a class="dropdown-item" href="#">Another action</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="#">Something else</a></li>
                </ul>
            </div>
            
            <!-- Popover -->
            <button type="button" class="btn btn-warning" data-bs-toggle="popover" title="Popover title" data-bs-content="This is a popover content">
                Click for Popover
            </button>
        </div>
    </div>
    
    <!-- Bootstrap Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Card Title 1</h5>
                    <p class="card-text">This is a test card to verify Bootstrap CSS is working.</p>
                    <a href="#" class="btn btn-primary">Go somewhere</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Card Title 2</h5>
                    <p class="card-text">Another test card with Bootstrap styling.</p>
                    <a href="#" class="btn btn-success">Action</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Card Title 3</h5>
                    <p class="card-text">Third test card to check grid system.</p>
                    <a href="#" class="btn btn-info">Learn more</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap Icons Test -->
    <div class="row mb-4">
        <div class="col-12">
            <h3>Bootstrap Icons</h3>
            <i class="bi bi-heart-fill text-danger fs-2 me-3"></i>
            <i class="bi bi-star-fill text-warning fs-2 me-3"></i>
            <i class="bi bi-check-circle-fill text-success fs-2 me-3"></i>
            <i class="bi bi-envelope-fill text-primary fs-2 me-3"></i>
            <i class="bi bi-cart-fill text-info fs-2"></i>
        </div>
    </div>
    
    <!-- Bootstrap Grid -->
    <div class="row">
        <div class="col-12">
            <h3>Bootstrap Grid System</h3>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="bg-primary text-white p-3 text-center">Col 1</div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="bg-secondary text-white p-3 text-center">Col 2</div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="bg-success text-white p-3 text-center">Col 3</div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="bg-danger text-white p-3 text-center">Col 4</div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="testModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bootstrap Modal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>This modal demonstrates that Bootstrap JavaScript is working correctly!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
        </div>
    </div>
</div>
@endsection