

<?php $__env->startSection('content'); ?>
<div class="container-xl px-4 mt-4">
    <hr class="mt-0 mb-4" />

    <div class="row">
        <div class="col-xl-12">
            <div class="card mb-4">
                <div class="card-header">Create New Post</div>
                <div class="card-body">
                    <form action="<?php echo e(route('create_post.store')); ?>" method="POST" id="post_form">
                        <?php echo csrf_field(); ?>
                        <div class="row gx-3 mb-3">
                            <div class="col-md-3">
                                <label class="small mb-1">Select Group</label>
                                <select name="group_id" id="group_id" class="form-control" required>
                                    <option value="">Select Group</option>
                                    <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($group->group_id); ?>" <?php echo e(old('group_id') == $group->group_id ? 'selected' : ''); ?>>
                                            <?php echo e($group->name); ?> (<?php echo e($group->group_id); ?>)
                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Post Title</label>
                                <input type="text" name="user" id="user" class="form-control" placeholder="Enter Post Title" required value="<?php echo e(old('user')); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="small mb-1">Description</label>
                                <input type="text" name="description" id="description" class="form-control" placeholder="Enter Description" value="<?php echo e(old('description')); ?>">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <input type="submit" class="btn btn-primary w-100" id="save-btn" value="Save Post">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            
            <div class="card">
                <div class="card-body">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                    <?php endif; ?>

                    <table class="table table-bordered text-center">
                        <thead>
                            <tr>
                                <th>Group ID</th>
                                <th>Group Name</th>
                                <th>Post Title</th>
                                <th>Description</th>
                                <th>Created Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr id="row_<?php echo e($post->id); ?>">
                                <td><span id="group_id_<?php echo e($post->id); ?>"><?php echo e($post->group_id); ?></span></td>
                                <td><span id="group_name_<?php echo e($post->id); ?>"><?php echo e($post->group->name ?? 'N/A'); ?></span></td>
                                <td><span id="user_<?php echo e($post->id); ?>"><?php echo e($post->user); ?></span></td>
                                <td><span id="description_<?php echo e($post->id); ?>"><?php echo e($post->description); ?></span></td>
                                <td><?php echo e($post->created_at->format('Y-m-d')); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary edit-btn" data-id="<?php echo e($post->id); ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="<?php echo e(route('create_post.destroy', $post->id)); ?>"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Are you sure you want to delete this post?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6">No posts found.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    let currentId = null;

    function updatetodatabase(e) {
        e.preventDefault();

        let group_id_ = $('#group_id').val();
        let user_ = $('#user').val();
        let description_ = $('#description').val();

        $.ajax({
            url: '/create_post/update/' + currentId,
            type: 'POST',
            data: {
                _token: '<?php echo e(csrf_token()); ?>',
                group_id: group_id_,
                user: user_,
                description: description_
            },
            success: function (response) {
                if (response === true || response.success) {
                    $(`#group_id_${currentId}`).html(group_id_);
                    $(`#user_${currentId}`).html(user_);
                    $(`#description_${currentId}`).html(description_);
                    
                    // Update group name display
                    let selectedGroupName = $('#group_id option:selected').text().split(' (')[0];
                    $(`#group_name_${currentId}`).html(selectedGroupName);

                    $('#group_id').val("");
                    $('#user').val("");
                    $('#description').val("");

                    $('#save-btn').val("Save Post").off('click');
                    $('#post_form').attr('action', '<?php echo e(route("create_post.store")); ?>');
                }
            }
        });
    }

    $(document).ready(function () {
        $('.edit-btn').click(function () {
            let id = $(this).data('id');
            currentId = id;

            let group_id = $(`#group_id_${id}`).text();
            let user = $(`#user_${id}`).text();
            let description = $(`#description_${id}`).text();

            $('#group_id').val(group_id);
            $('#user').val(user);
            $('#description').val(description);

            $('#save-btn').val("Update").off('click').on('click', updatetodatabase);
            $('#post_form').attr('action', ''); // cancel normal form submission
            $('html, body').animate({ scrollTop: 0 }, 'fast');
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/dd_menu/create_post.blade.php ENDPATH**/ ?>