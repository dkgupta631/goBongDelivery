<div>
    <!-- Navbar start -->
        <div class="container-fluid fixed-top">
            <div class="container topbar bg-primary d-none d-lg-block">
                <div class="d-flex justify-content-between">
                    <div class="top-info ps-2">
                        <small class="me-3"><i class="fas fa-map-marker-alt me-2 text-secondary"></i> <a href="#" class="text-white">Beer City Poipet Zone 3</a></small>
                        <small class="me-3"><i class="fas fa-envelope me-2 text-secondary"></i><a href="#" class="text-white">contact.gobongdelivery@gmail.com</a></small>
                    </div>
                    <div class="top-link pe-2">
                        <a href="#" class="text-white"><small class="text-white mx-2"><?php echo e(__('message.Privacy Policy')); ?></small>/</a>
                        <a href="#" class="text-white"><small class="text-white mx-2"><?php echo e(__('message.Terms of Use')); ?></small>/</a>
                        <a href="#" class="text-white"><small class="text-white ms-2"><?php echo e(__('message.Sales and Refunds')); ?></small></a>
                    </div>
                </div>
            </div>
            <div class="container px-0">
                <nav class="navbar navbar-light bg-white navbar-expand-xl">
                    <a href="index.html" class="navbar-brand"><h1 class="text-primary display-6">Go Bong Delivery</h1></a>
                    <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars text-primary"></span>
                    </button>
                    <div class="collapse navbar-collapse bg-white" id="navbarCollapse">
                        <div class="navbar-nav mx-auto">
                            <a href="/" class="nav-item nav-link active"><?php echo e(__('message.Home')); ?></a>
                            
                            <a href="#" class="nav-item nav-link"><?php echo e(__('message.Account')); ?></a>
                            <a href="shop-detail.html" class="nav-item nav-link"><?php echo e(__('message.My Order')); ?></a>
                            
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->get('locale') == 'th-TH'): ?>
                                       <img src="<?php echo e(url('website/assets/flags/th.png')); ?>" alt="th-TH" height="23px" width="35px" class="flag-css">
                                        <?php elseif(session()->get('locale') == 'km'): ?>
                                        <img src="<?php echo e(url('website/assets/flags/kh.png')); ?>" alt="km" height="23px" width="35px" class="flag-css">
                                        <?php elseif(session()->get('locale') == 'en'): ?>
                                        <img src="<?php echo e(url('website/assets/flags/en.png')); ?>" alt="en" height="23px" width="35px" class="flag-css">
                                        <?php else: ?>
                                        <?php echo e(__('message.Language')); ?>

                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </a>
                                <div class="dropdown-menu m-0 bg-secondary rounded-0">
                                   
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $language): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <a href="<?php echo e(route('change.lang', ['lang' => $language->code])); ?>" class="dropdown-item">
                                                <img src="<?php echo e(Storage::disk(config('filesystems.uploads'))->url($language->icon ?? '')); ?>" alt="en" height="23px" width="35px" class="flag-css">
                                                <span><?php echo e($language->name); ?></span> 
                                            </a>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <a href="<?php echo e(route('change.lang', ['lang' => 'en'])); ?>" class="dropdown-item">English</a>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                </div>
                            </div>
                            <a href="#" class="nav-item nav-link"><?php echo e(__('message.Logout')); ?></a>
                            
                        </div>
                        <div class="d-flex m-3 me-0">
                            <button class="btn-search btn border border-secondary btn-md-square rounded-circle bg-white me-4" data-bs-toggle="modal" data-bs-target="#searchModal"><i class="fas fa-search text-primary"></i></button>
                            <a href="#" class="position-relative me-4 my-auto">
                                <i class="fa fa-shopping-bag fa-2x"></i>
                                <span class="position-absolute bg-secondary rounded-circle d-flex align-items-center justify-content-center text-dark px-1" style="top: -5px; left: 15px; height: 20px; min-width: 20px;">3</span>
                            </a>
                            <a href="#" class="my-auto">
                                <i class="fas fa-user fa-2x"></i>
                            </a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
        <!-- Navbar End -->
         <!-- Modal Search Start -->
        <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content rounded-0">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel"><?php echo e(__('message.Find a product store')); ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body d-flex align-items-center">
                        <div class="input-group w-75 mx-auto d-flex">
                            <input type="search" class="form-control p-3" placeholder="<?php echo e(__('message.Search here')); ?>..." aria-describedby="search-icon-1">
                            <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal Search End -->
</div>
<?php /**PATH /Users/dkgupta/projects/goBongDelivery/resources/views/livewire/website/header.blade.php ENDPATH**/ ?>