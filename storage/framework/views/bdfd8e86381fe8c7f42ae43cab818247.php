<?php $__env->startSection('title', 'Create Category'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title text-white font-weight-bold">Add Category</h3>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 ps-0">
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.categories.index')); ?>" class="text-muted">Categories</a></li>
        <li class="breadcrumb-item active text-success" aria-current="page">Create</li>
      </ol>
    </nav>
  </div>
</div>

<div class="row">
  <div class="col-lg-6 mx-auto">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-white mb-4">New Category Information</h4>

        <form action="<?php echo e(route('admin.categories.store')); ?>" method="POST">
          <?php echo csrf_field(); ?>

          <div class="form-group mb-3">
            <label for="name_en" class="form-label text-light">Category Name (English) <span class="text-danger">*</span></label>
            <input type="text" class="form-control text-white <?php $__errorArgs = ['name_en'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="name_en" name="name_en" value="<?php echo e(old('name_en')); ?>" placeholder="e.g., Dairy & Eggs" required>
            <?php $__errorArgs = ['name_en'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="invalid-feedback"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          <div class="form-group mb-3">
            <label for="name_ar" class="form-label text-light">Category Name (Arabic) <span class="text-danger">*</span></label>
            <input type="text" class="form-control text-white <?php $__errorArgs = ['name_ar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="name_ar" name="name_ar" value="<?php echo e(old('name_ar')); ?>" placeholder="e.g., ألبان وبيض" dir="rtl" required>
            <?php $__errorArgs = ['name_ar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="invalid-feedback"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          <div class="form-group mb-4">
            <label for="parent_id" class="form-label text-light">Parent Category (Optional)</label>
            <select class="form-select text-white bg-dark border-secondary" id="parent_id" name="parent_id">
              <option value="">None (Top-level Category)</option>
              <?php $__currentLoopData = $parents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($parent->id); ?>" <?php echo e(old('parent_id') == $parent->id ? 'selected' : ''); ?>>
                  <?php echo e($parent->name_en ?? $parent->name); ?>

                </option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <small class="form-text text-muted">Select a parent if this category serves as a subcategory.</small>
          </div>

          <div class="d-flex justify-content-end gap-2">
            <a href="<?php echo e(route('admin.categories.index')); ?>" class="btn btn-dark">Cancel</a>
            <button type="submit" class="btn btn-success px-4">Create Category</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH G:\Laravel Work Simulation\Grocery-round-13\resources\views/admin/categories/create.blade.php ENDPATH**/ ?>