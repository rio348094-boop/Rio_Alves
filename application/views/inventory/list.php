<div class="container-fluid">
    <h1>Inventory</h1>
    
    <div class="row mb-3">
        <div class="col-md-6">
            <a href="<?php echo base_url('inventory/add'); ?>" class="btn btn-primary">Add New Item</a>
            <a href="<?php echo base_url('inventory/low_stock'); ?>" class="btn btn-warning">Low Stock Items</a>
        </div>
    </div>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Part Code</th>
                <th>Part Name</th>
                <th>Category</th>
                <th>In Stock</th>
                <th>Unit Cost</th>
                <th>Selling Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($inventory as $item): ?>
            <tr>
                <td><?php echo $item->part_code; ?></td>
                <td><?php echo $item->part_name; ?></td>
                <td><?php echo $item->category; ?></td>
                <td>
                    <span class="badge badge-<?php echo ($item->quantity_in_stock < $item->minimum_stock_level) ? 'danger' : 'success'; ?>">
                        <?php echo $item->quantity_in_stock; ?>
                    </span>
                </td>
                <td>$<?php echo number_format($item->unit_cost, 2); ?></td>
                <td>$<?php echo number_format($item->selling_price, 2); ?></td>
                <td><?php echo $item->reorder_status; ?></td>
                <td>
                    <a href="<?php echo base_url('inventory/edit/' . $item->id); ?>" class="btn btn-warning btn-xs">Edit</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
