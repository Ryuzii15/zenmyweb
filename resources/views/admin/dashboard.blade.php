@extends('layouts.admin')

@section('content')
<div class="header-actions">
    <h1 class="page-title">Dashboard</h1>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background-color: #4f46e5;">
            <i class="fas fa-newspaper"></i>
        </div>
        <div class="stat-info">
            <h3>Total News</h3>
            <p>{{ $totalNews }}</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background-color: #10b981;">
            <i class="fas fa-tags"></i>
        </div>
        <div class="stat-info">
            <h3>Categories</h3>
            <p>{{ $totalCategories }}</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background-color: #f59e0b;">
            <i class="fas fa-comments"></i>
        </div>
        <div class="stat-info">
            <h3>Comments</h3>
            <p>{{ $totalComments }}</p>
        </div>
    </div>
</div>

<div class="card">
    <!-- Could add recent activity here -->
</div>
@endsection
