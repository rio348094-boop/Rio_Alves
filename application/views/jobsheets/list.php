<div class="container-fluid">
    <h1>Job Sheets</h1>
    
    <a href="<?php echo base_url('jobsheets/add'); ?>" class="btn btn-primary mb-3">Create New Job Sheet</a>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Job #</th>
                <th>Customer</th>
                <th>Vehicle</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Assigned Staff</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($job_sheets as $job): ?>
            <tr>
                <td><?php echo $job->job_number; ?></td>
                <td><?php echo $job->customer_name; ?></td>
                <td><?php echo $job->registration_number; ?></td>
                <td>
                    <span class="label label-<?php echo ($job->status == 'Completed') ? 'success' : 'info'; ?>">
                        <?php echo $job->status; ?>
                    </span>
                </td>
                <td><?php echo $job->priority; ?></td>
                <td><?php echo $job->staff_name; ?></td>
                <td><?php echo date('Y-m-d', strtotime($job->job_date)); ?></td>
                <td>
                    <a href="<?php echo base_url('jobsheets/view/' . $job->id); ?>" class="btn btn-info btn-xs">View</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
