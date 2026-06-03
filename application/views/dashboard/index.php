<div class="container-fluid">
    <h1>Dashboard</h1>
    
    <div class="row">
        <div class="col-md-3">
            <div class="panel panel-primary">
                <div class="panel-heading">Total Customers</div>
                <div class="panel-body">
                    <h3><?php echo $total_customers; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-info">
                <div class="panel-heading">Active Jobs</div>
                <div class="panel-body">
                    <h3><?php echo $active_jobs; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-warning">
                <div class="panel-heading">Pending Jobs</div>
                <div class="panel-body">
                    <h3><?php echo $pending_jobs; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel panel-danger">
                <div class="panel-heading">Open Complaints</div>
                <div class="panel-body">
                    <h3><?php echo $open_complaints; ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <hr>
    
    <div class="row">
        <div class="col-md-6">
            <h3>Recent Jobs</h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Job #</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>Priority</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_jobs as $job): ?>
                    <tr>
                        <td><?php echo $job->job_number; ?></td>
                        <td><?php echo $job->customer_name; ?></td>
                        <td><?php echo $job->status; ?></td>
                        <td><?php echo $job->priority; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="col-md-6">
            <h3>Low Stock Items</h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Part Name</th>
                        <th>In Stock</th>
                        <th>Min Level</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($low_stock_items as $item): ?>
                    <tr>
                        <td><?php echo $item->part_name; ?></td>
                        <td><?php echo $item->quantity_in_stock; ?></td>
                        <td><?php echo $item->minimum_stock_level; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
