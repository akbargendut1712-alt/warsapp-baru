<?php if($paginator->hasPages()): ?> 
<div class="pagination-arrows-wrapper"> 
    <div class="pagination-arrows"> 
        <?php if($paginator->onFirstPage()): ?> 
            <button class="arrow-btn arrow-left" disabled aria-label="Halaman Sebelumnya">
                <i class="fa fa-chevron-left"></i>
            </button> 
        <?php else: ?> 
            <a href="<?php echo e($paginator->previousPageUrl()); ?>" class="arrow-btn arrow-left" aria-label="Halaman Sebelumnya">
                <i class="fa fa-chevron-left"></i>
            </a> 
        <?php endif; ?> 

        <span class="page-info"><?php echo e($paginator->currentPage()); ?> / <?php echo e($paginator->lastPage()); ?></span>

        <?php if($paginator->hasMorePages()): ?> 
            <a href="<?php echo e($paginator->nextPageUrl()); ?>" class="arrow-btn arrow-right" aria-label="Halaman Berikutnya">
                <i class="fa fa-chevron-right"></i>
            </a> 
        <?php else: ?> 
            <button class="arrow-btn arrow-right" disabled aria-label="Halaman Berikutnya">
                <i class="fa fa-chevron-right"></i>
            </button> 
        <?php endif; ?> 
    </div> 
</div> 
<?php endif; ?> <?php /**PATH C:\mencoba\resources\views/vendor/pagination/custom.blade.php ENDPATH**/ ?>