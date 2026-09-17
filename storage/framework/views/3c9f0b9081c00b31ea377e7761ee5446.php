<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Sales Report</title>
</head>

<body style="
    margin:0;
    padding:0;
    background-color:#f4f6f8;
    font-family:Arial, Helvetica, sans-serif;
    color:#1f2937;
">

    <table width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td align="center" style="padding:40px 15px;">

                <table
                    width="100%"
                    cellpadding="0"
                    cellspacing="0"
                    border="0"
                    style="
                    max-width:750px;
                    background:#ffffff;
                    border-radius:14px;
                    overflow:hidden;
                ">

                    <!-- Header -->
                    <tr>
                        <td style="
                        background:#111827;
                        padding:30px;
                        text-align:center;
                    ">
                            <h1 style="
                            margin:0;
                            color:#ffffff;
                            font-size:26px;
                        ">
                                Daily Sales Report
                            </h1>

                            <p style="
                            margin:10px 0 0;
                            color:#d1d5db;
                            font-size:14px;
                        ">
                                <?php echo e($report['date']); ?>

                            </p>
                        </td>
                    </tr>

                    <!-- Summary -->
                    <tr>
                        <td style="padding:30px;">

                            <h2 style="
                            margin:0 0 20px;
                            font-size:20px;
                            color:#111827;
                        ">
                                Sales Summary
                            </h2>

                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>

                                    <td width="50%" style="padding:7px;">
                                        <div style="
                                        border:1px solid #e5e7eb;
                                        border-radius:10px;
                                        padding:18px;
                                    ">
                                            <p style="
                                            margin:0 0 7px;
                                            color:#6b7280;
                                            font-size:13px;
                                        ">
                                                Total Orders
                                            </p>

                                            <strong style="
                                            font-size:25px;
                                            color:#111827;
                                        ">
                                                <?php echo e($report['total_orders']); ?>

                                            </strong>
                                        </div>
                                    </td>

                                    <td width="50%" style="padding:7px;">
                                        <div style="
                                        border:1px solid #e5e7eb;
                                        border-radius:10px;
                                        padding:18px;
                                    ">
                                            <p style="
                                            margin:0 0 7px;
                                            color:#6b7280;
                                            font-size:13px;
                                        ">
                                                Total Sales
                                            </p>

                                            <strong style="
                                            font-size:25px;
                                            color:#16a34a;
                                        ">
                                                $<?php echo e(number_format($report['total_sales'], 2)); ?>

                                            </strong>
                                        </div>
                                    </td>

                                </tr>

                                <tr>

                                    <td width="50%" style="padding:7px;">
                                        <div style="
                                        border:1px solid #e5e7eb;
                                        border-radius:10px;
                                        padding:18px;
                                    ">
                                            <p style="
                                            margin:0 0 7px;
                                            color:#6b7280;
                                            font-size:13px;
                                        ">
                                                Shipped Orders
                                            </p>

                                            <strong style="font-size:25px;">
                                                <?php echo e($report['shipped_orders']); ?>

                                            </strong>
                                        </div>
                                    </td>

                                    <td width="50%" style="padding:7px;">
                                        <div style="
                                        border:1px solid #e5e7eb;
                                        border-radius:10px;
                                        padding:18px;
                                    ">
                                            <p style="
                                            margin:0 0 7px;
                                            color:#6b7280;
                                            font-size:13px;
                                        ">
                                                Items Sold
                                            </p>

                                            <strong style="font-size:25px;">
                                                <?php echo e($report['total_items']); ?>

                                            </strong>
                                        </div>
                                    </td>

                                </tr>
                            </table>


                            <!-- Order Status -->
                            <h2 style="
                            margin:35px 0 15px;
                            font-size:20px;
                        ">
                                Order Status
                            </h2>

                            <table width="100%" cellpadding="0" cellspacing="0"
                                style="border-collapse:collapse;">

                                <tr>
                                    <td style="padding:12px; border-bottom:1px solid #eee;">
                                        Shipped
                                    </td>

                                    <td align="right"
                                        style="padding:12px; border-bottom:1px solid #eee;">
                                        <?php echo e($report['shipped_orders']); ?>

                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:12px; border-bottom:1px solid #eee;">
                                        Pending
                                    </td>

                                    <td align="right"
                                        style="padding:12px; border-bottom:1px solid #eee;">
                                        <?php echo e($report['pending_orders']); ?>

                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:12px; border-bottom:1px solid #eee;">
                                        Canceled
                                    </td>

                                    <td align="right"
                                        style="padding:12px; border-bottom:1px solid #eee;">
                                        <?php echo e($report['canceled_orders']); ?>

                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:12px;">
                                        Returned
                                    </td>

                                    <td align="right" style="padding:12px;">
                                        <?php echo e($report['returned_orders']); ?>

                                    </td>
                                </tr>

                            </table>


                            <!-- Best Selling Products -->
                            <?php if(count($report['products'])): ?>

                            <h2 style="
        margin:35px 0 15px;
        font-size:20px;
    ">
                                Top Selling Products
                            </h2>

                            <table width="100%"
                                cellpadding="0"
                                cellspacing="0"
                                style="border-collapse:collapse;">

                                <tr style="background:#f9fafb;">
                                    <th align="left" style="padding:12px;">
                                        Product
                                    </th>

                                    <th align="center" style="padding:12px;">
                                        Quantity
                                    </th>

                                    <th align="right" style="padding:12px;">
                                        Sales
                                    </th>
                                </tr>

                                <?php $__currentLoopData = array_slice($report['products'], 0, 10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <tr>
                                    <td style="
                    padding:12px;
                    border-bottom:1px solid #eee;
                ">
                                        <?php echo e($product['product']); ?>

                                    </td>

                                    <td align="center" style="
                    padding:12px;
                    border-bottom:1px solid #eee;
                ">
                                        <?php echo e($product['quantity']); ?>

                                    </td>

                                    <td align="right" style="
                    padding:12px;
                    border-bottom:1px solid #eee;
                ">
                                        $<?php echo e(number_format($product['sales'], 2)); ?>

                                    </td>
                                </tr>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </table>

                            <?php endif; ?>

                        </td>
                    </tr>


                    <!-- Footer -->
                    <tr>
                        <td style="
                        padding:25px;
                        text-align:center;
                        background:#f9fafb;
                        border-top:1px solid #e5e7eb;
                    ">

                            <p style="
                            margin:0;
                            font-size:13px;
                            color:#6b7280;
                        ">
                                This is an automated daily sales report.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html><?php /**PATH C:\xampp\htdocs\huma-\Grocery-round-13\resources\views\emails\daily-sales-report.blade.php ENDPATH**/ ?>