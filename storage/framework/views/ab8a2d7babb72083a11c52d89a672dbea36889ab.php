

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Odaberi svoju ulogu</h5>
                </div>

                <?php if(!Auth::guest()): ?>
                    <div class="card-body">
                        <form method="post" action="home">
                            <?php echo csrf_field(); ?>

                            <div class="mb-3">
                                <label for="role" class="form-label">Uloga</label>
                                <select required class="form-select" name="role" id="role">
                                    <option value="Admin">Admin</option>
                                    <option value="Profesor">Profesor</option>
                                    <option value="Student">Student</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success w-100">Nastavi</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\student\NWP-LV5\resources\views/role_selection.blade.php ENDPATH**/ ?>