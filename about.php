<?php
session_start(); 
include 'header.php';
include 'navbar.php';
?>

<!-- About Section -->
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-md-11">
            <div class="card shadow border-0 rounded-4 overflow-hidden">
                <!-- Cover Banner -->
                <div class="p-5 text-center text-white" style="background: linear-gradient(135deg, #1f3a5f, #2b4f80);">
                    <h1 class="display-5 fw-bold mb-2">About AB Office Supplies</h1>
                    <p class="lead text-white-50 mb-0">Crafting Inspiring and Productive Workspaces Since 2026</p>
                </div>

                <div class="card-body p-5">
                    
                    <!-- Our Story -->
                    <div class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">Our Story</h3>
                        <p class="text-secondary leading-relaxed">
                            AB Office Supplies was founded in 2026 by workspace enthusiasts <strong>Abit Jirha</strong> and <strong>Abinuman Abby</strong>. As remote working and modern corporate offices shifted towards more dynamic setups, we noticed a critical gap: it was incredibly difficult to find office equipment that was both ergonomically sound and visually inspiring without paying designer prices.
                        </p>
                        <p class="text-secondary leading-relaxed">
                            Started as an educational project, AB Office Supplies grew out of a shared passion for workspace organization, interior layout design, and digital ecommerce experiences. Today, we supply carefully selected desks, high-performance ergonomic seating, spatial storage solutions, and everyday accessories to workers, students, and businesses alike.
                        </p>
                    </div>

                    <hr class="my-4 text-muted opacity-25">

                    <!-- Mission & Vision -->
                    <div class="row g-4 mb-5">
                        <div class="col-md-6">
                            <h4 class="fw-bold text-dark mb-3">Our Mission</h4>
                            <p class="text-secondary">
                                To empower professionals and students by providing furniture and organization accessories that enhance physical comfort, protect wellness, and elevate focus in any environment.
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h4 class="fw-bold text-dark mb-3">Our Values</h4>
                            <p class="text-secondary">
                                We believe in high-grade materials, ergonomic integrity, sustainable design choices, and absolute transparency in customer support. Every product in our catalog is hand-verified for quality.
                            </p>
                        </div>
                    </div>

                    <hr class="my-4 text-muted opacity-25">

                    <!-- Founders Panel -->
                    <div class="mb-5 text-center">
                        <h4 class="fw-bold text-dark mb-4">Meet the Co-Founders</h4>
                        <div class="row justify-content-center g-4">
                            <!-- Founder 1 -->
                            <div class="col-sm-5">
                                <div class="p-4 border rounded-4 bg-light shadow-xs h-100">
                                    <h5 class="fw-bold text-dark mb-1">Abit Jirha</h5>
                                    <span class="badge bg-secondary mb-3">Co-Founder & Product Lead</span>
                                    <p class="small text-muted mb-0">Product design enthusiast focusing on sourcing the finest materials and ergonomic chairs for modern desks.</p>
                                </div>
                            </div>
                            <!-- Founder 2 -->
                            <div class="col-sm-5">
                                <div class="p-4 border rounded-4 bg-light shadow-xs h-100">
                                    <h5 class="fw-bold text-dark mb-1">Abinuman Abby</h5>
                                    <span class="badge bg-secondary mb-3">Co-Founder & Tech Lead</span>
                                    <p class="small text-muted mb-0">Software engineering developer dedicated to building secure, fast, and satisfying ecommerce workflows.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4 text-muted opacity-25">

                    <!-- Selling Points -->
                    <div class="row text-center g-3 mt-4">
                        <div class="col-md-4">
                            <div class="p-3">
                                <h5 class="text-primary font-weight-bold mb-2">Premium Selection</h5>
                                <p class="small text-muted">Curated office chairs and storage items designed for maximum durability and comfort.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3">
                                <h5 class="text-primary font-weight-bold mb-2">Secure Platform</h5>
                                <p class="small text-muted">Built with robust frameworks to ensure all account transactions and catalog updates run securely.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3">
                                <h5 class="text-primary font-weight-bold mb-2">Fast Dispatch</h5>
                                <p class="small text-muted">All logistics are organized immediately to guarantee delivery to your workspace within 3-5 working days.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php 
include 'footer.php'; 
?>