
<?php $__env->startSection('content'); ?>
<!-- contentAwal -->
<div class="row">
<div class="col-12">
<div class="card">
<div class="card-body">
<h5 class="card-title"><?php echo e($judul); ?> <br><br>
</h5>
<div class="table-responsive">
<table id="zero_config" class="table table-striped table-bordered">
<thead>
<tr>
<th>No</th>
<th>Nama</th>
<th>Email</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php $__currentLoopData = $index; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
<td> <?php echo e($loop->iteration); ?> </td>
<td> <?php echo e($row->user->nama); ?> </td>
<td> <?php echo e($row->user->email); ?> </td>
<td>
<a href="#" title="Ubah Data">
    button>
</a>
<a href="#" title="Ubah Data">
<button type="button" class="btn btn-cyan btnsm"><i class="far fa-edit"></i> Ubah</button>
</a>
<form method="POST" action="#" style="display: inlineblock;">
<?php echo method_field('delete'); ?>
<?php echo csrf_field(); ?>
<button type="submit" class="btn btn-danger btn-sm
show_confirm" data-konf-delete="<?php echo e($row->nama); ?>" title='Hapus Data'>
<i class="fas fa-trash"></i> Hapus</button>
</form>
</td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
<!-- contentAkhir -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.v_layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\tokoweb2\resources\views/backend/v_customer/index.blade.php ENDPATH**/ ?>