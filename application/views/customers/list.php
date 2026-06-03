<div class="container-fluid">
    <h1>Customers</h1>
    
    <div class="row mb-3">
        <div class="col-md-6">
            <a href="<?php echo base_url('customers/add'); ?>" class="btn btn-primary">Add New Customer</a>
        </div>
        <div class="col-md-6">
            <form action="<?php echo base_url('customers/search'); ?>" method="get" class="form-inline">
                <input type="text" name="q" class="form-control" placeholder="Search customers...">
                <button type="submit" class="btn btn-default">Search</button>
            </form>
        </div>
    </div>
    
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>City</th>
                <th>Type</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customers as $customer): ?>
            <tr>
                <td><?php echo $customer->name; ?></td>
                <td><?php echo $customer->phone; ?></td>
                <td><?php echo $customer->email; ?></td>
                <td><?php echo $customer->city; ?></td>
                <td><?php echo $customer->customer_type; ?></td>
                <td><?php echo $customer->status; ?></td>
                <td>
                    <a href="<?php echo base_url('customers/view/' . $customer->id); ?>" class="btn btn-info btn-xs">View</a>
                    <a href="<?php echo base_url('customers/edit/' . $customer->id); ?>" class="btn btn-warning btn-xs">Edit</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
