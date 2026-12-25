<!-- Fruits Shop Start-->
        <div class="container-fluid fruite">
            <div class="container py-5">
                <div class="tab-class text-center">
                    <div class="row g-4">
                        <div class="col-lg-4 text-start">
                            
                            <h2>💯<?php echo e(__('message.great restaurants')); ?></h2>
                        </div>
                        <div class="col-lg-8 text-end">
                            
                        </div>
                    </div>
                    <div class="tab-content">
                        <div id="tab-1" class="tab-pane fade show p-0 active">
                            <div class="row g-4">
                                <div class="col-lg-12">
                                    <div class="row g-4">

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($shopLists)): ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $shopLists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="col-6 col-md-4 col-lg-2">
                                                    <div class="rounded position-relative fruite-item">
                                                        <div class="fruite-img">
                                                            <img src="<?php echo e(Storage::disk(config('filesystems.uploads'))->url($row->stor_photo ?? '') ?? 'http://127.0.0.1:8000/website/assets/img/fruite-item-5.jpg'); ?>" class="promotion-img w-100 rounded-top" alt="">
                                                        </div>
                                                        <div class="text-white bg-secondary  rounded position-absolute promotion-trip" style="">Promotion</div>
                                                        <div class="p-2 border border-secondary border-top-0 rounded-bottom">
                                                           
                                                            <div class="d-flex justify-content-between flex-lg-wrap">
                                                                <p class="text-dark  mb-0"><?php echo e($row->distance_from_office ? $row->distance_from_office . ' ' . __('message.km') : ''); ?></p>
                                                                <p class="text-dark  mb-0"><i class="fas fa-star text-warning"></i> 3.8</p>
                                                            </div>
                                                            <div class="d-flex justify-content-between flex-lg-wrap">
                                                                <p><i class="fas fa-shipping-fast me-2 text-primary"></i><?php echo e($row->distance_from_office < 1 ? __('message.Free shipping') : '10 bhat'); ?></p>
                                                                <p class=""><?php echo e($row->cuisine ? __('message.' . $row->cuisine) : ''); ?></p>
                                                            </div>
                                                            <p><?php echo e(__('message.Opening hours')); ?>:
                                                                <?php echo e($row->opentime ? \Carbon\Carbon::createFromFormat('H:i:s', $row->opentime)->format('h:i A') : ''); ?>

                                                                -
                                                                <?php echo e($row->closetime ? \Carbon\Carbon::createFromFormat('H:i:s', $row->closetime)->format('h:i A') : ''); ?>

                                                            </p>


                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> 
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($shopLists)): ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $shopLists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="col-6 col-md-4 col-lg-2">
                                                    <div class="rounded position-relative fruite-item">
                                                        <div class="fruite-img">
                                                            <img src="<?php echo e(Storage::disk(config('filesystems.uploads'))->url($row->stor_photo ?? '') ?? 'http://127.0.0.1:8000/website/assets/img/fruite-item-5.jpg'); ?>" class="promotion-img w-100 rounded-top" alt="">
                                                        </div>
                                                        <div class="text-white bg-secondary  rounded position-absolute promotion-trip" style="">Promotion</div>
                                                        <div class="p-2 border border-secondary border-top-0 rounded-bottom">
                                                           
                                                            <div class="d-flex justify-content-between flex-lg-wrap">
                                                                <p class="text-dark  mb-0"><?php echo e($row->distance_from_office ? $row->distance_from_office . ' ' . __('message.km') : ''); ?></p>
                                                                <p class="text-dark  mb-0"><i class="fas fa-star text-warning"></i> 3.8</p>
                                                            </div>
                                                            <div class="d-flex justify-content-between flex-lg-wrap">
                                                                <p><i class="fas fa-shipping-fast me-2 text-primary"></i><?php echo e($row->distance_from_office < 1 ? __('message.Free shipping') : '10 bhat'); ?></p>
                                                                <p class=""><?php echo e($row->cuisine ? __('message.' . $row->cuisine) : ''); ?></p>
                                                            </div>
                                                            <p><?php echo e(__('message.Opening hours')); ?>:
                                                                <?php echo e($row->opentime ? \Carbon\Carbon::createFromFormat('H:i:s', $row->opentime)->format('h:i A') : ''); ?>

                                                                -
                                                                <?php echo e($row->closetime ? \Carbon\Carbon::createFromFormat('H:i:s', $row->closetime)->format('h:i A') : ''); ?>

                                                            </p>


                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> 
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($shopLists)): ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $shopLists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="col-6 col-md-4 col-lg-2">
                                                    <div class="rounded position-relative fruite-item">
                                                        <div class="fruite-img">
                                                            <img src="<?php echo e(Storage::disk(config('filesystems.uploads'))->url($row->stor_photo ?? '') ?? 'http://127.0.0.1:8000/website/assets/img/fruite-item-5.jpg'); ?>" class="promotion-img w-100 rounded-top" alt="">
                                                        </div>
                                                        <div class="text-white bg-secondary  rounded position-absolute promotion-trip" style="">Promotion</div>
                                                        <div class="p-2 border border-secondary border-top-0 rounded-bottom">
                                                           
                                                            <div class="d-flex justify-content-between flex-lg-wrap">
                                                                <p class="text-dark  mb-0"><?php echo e($row->distance_from_office ? $row->distance_from_office . ' ' . __('message.km') : ''); ?></p>
                                                                <p class="text-dark  mb-0"><i class="fas fa-star text-warning"></i> 3.8</p>
                                                            </div>
                                                            <div class="d-flex justify-content-between flex-lg-wrap">
                                                                <p><i class="fas fa-shipping-fast me-2 text-primary"></i><?php echo e($row->distance_from_office < 1 ? __('message.Free shipping') : '10 bhat'); ?></p>
                                                                <p class=""><?php echo e($row->cuisine ? __('message.' . $row->cuisine) : ''); ?></p>
                                                            </div>
                                                            <p><?php echo e(__('message.Opening hours')); ?>:
                                                                <?php echo e($row->opentime ? \Carbon\Carbon::createFromFormat('H:i:s', $row->opentime)->format('h:i A') : ''); ?>

                                                                -
                                                                <?php echo e($row->closetime ? \Carbon\Carbon::createFromFormat('H:i:s', $row->closetime)->format('h:i A') : ''); ?>

                                                            </p>


                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> 
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($shopLists)): ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $shopLists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="col-6 col-md-4 col-lg-2">
                                                    <div class="rounded position-relative fruite-item">
                                                        <div class="fruite-img">
                                                            <img src="<?php echo e(Storage::disk(config('filesystems.uploads'))->url($row->stor_photo ?? '') ?? 'http://127.0.0.1:8000/website/assets/img/fruite-item-5.jpg'); ?>" class="promotion-img w-100 rounded-top" alt="">
                                                        </div>
                                                        <div class="text-white bg-secondary  rounded position-absolute promotion-trip" style="">Promotion</div>
                                                        <div class="p-2 border border-secondary border-top-0 rounded-bottom">
                                                           
                                                            <div class="d-flex justify-content-between flex-lg-wrap">
                                                                <p class="text-dark  mb-0"><?php echo e($row->distance_from_office ? $row->distance_from_office . ' ' . __('message.km') : ''); ?></p>
                                                                <p class="text-dark  mb-0"><i class="fas fa-star text-warning"></i> 3.8</p>
                                                            </div>
                                                            <div class="d-flex justify-content-between flex-lg-wrap">
                                                                <p><i class="fas fa-shipping-fast me-2 text-primary"></i><?php echo e($row->distance_from_office < 1 ? __('message.Free shipping') : '10 bhat'); ?></p>
                                                                <p class=""><?php echo e($row->cuisine ? __('message.' . $row->cuisine) : ''); ?></p>
                                                            </div>
                                                            <p><?php echo e(__('message.Opening hours')); ?>:
                                                                <?php echo e($row->opentime ? \Carbon\Carbon::createFromFormat('H:i:s', $row->opentime)->format('h:i A') : ''); ?>

                                                                -
                                                                <?php echo e($row->closetime ? \Carbon\Carbon::createFromFormat('H:i:s', $row->closetime)->format('h:i A') : ''); ?>

                                                            </p>


                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> 
                                       


                                      
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>      
            </div>
        </div>
        <!-- Fruits Shop End--><?php /**PATH /Users/dkgupta/projects/goBongDelivery/resources/views/livewire/website/shop-list.blade.php ENDPATH**/ ?>