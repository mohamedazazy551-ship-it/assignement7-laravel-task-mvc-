

<?php $__env->startSection('content'); ?>
<h2 class="mb-4">Dashboard</h2>
<div class="row">
    <div class="col-md-6">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Courses</h5>
                <p class="card-text display-4"><?php echo e($coursesCount); ?></p>
                <a href="<?php echo e(route('courses.index')); ?>" class="btn btn-light btn-sm">View Courses</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Students</h5>
                <p class="card-text display-4"><?php echo e($studentsCount); ?></p>
                <a href="<?php echo e(route('students.index')); ?>" class="btn btn-light btn-sm">View Students</a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\assigments\mohamed azazy - sun & wed 730 pm online - c48 assignment (7)\project\resources\views/dashboard.blade.php ENDPATH**/ ?>