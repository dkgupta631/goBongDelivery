<div>
     <!-- Vesitable Shop Start-->
        <div class="container-fluid vesitable">
            <div class="container py-3">
                <h1 class="mb-0 hidden">📌<?php echo e(__('message.Recommended shops')); ?></h1>
                <div class="owl-carousel vegetable-carousel justify-content-center">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($shopLists)): ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $shopLists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border border-primary rounded position-relative vesitable-item">
                                <div class="vesitable-img">
                                    <img src="<?php echo e(Storage::disk(config('filesystems.uploads'))->url($row->stor_photo ?? '') ?? 'http://127.0.0.1:8000/website/assets/img/fruite-item-5.jpg'); ?>" class="promotion-img img-fluid w-100 rounded-top" alt="">
                                </div>
                                <div class="text-white bg-primary rounded position-absolute popular-promotion-trip" style="top: 10px; right: 10px;">Promotion</div>
                                <div class="p-4 rounded-bottom">
                                    <h4><?php echo e(!empty($row->translationValue->stor_name) ? ucwords($row->translationValue->stor_name) : ''); ?></h4>
                                    <p><?php echo e($row->distance_from_office ? $row->distance_from_office . ' ' . __('message.km') : ''); ?></p>
                                    <div class="d-flex justify-content-between flex-lg-wrap">
                                        <p class="text-dark fs-5 fw-bold mb-0"><?php echo e($row->cuisine ? __('message.' . $row->cuisine) : ''); ?></p>
                                        <p class="text-dark fs-5 fw-bold mb-0"><i class="fas fa-star text-warning"></i> 3.8</p>
                                        
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> 
                   
                   
                </div>
            </div>
        </div>
        <!-- Vesitable Shop End -->
</div>
<?php /**PATH /Users/dkgupta/projects/goBongDelivery/resources/views/livewire/website/popular-shop-list.blade.php ENDPATH**/ ?>