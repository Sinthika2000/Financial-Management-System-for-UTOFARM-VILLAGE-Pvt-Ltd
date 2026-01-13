<!DOCTYPE html>
<html lang="en">
<head>
    <?php include "head.php" ?>
    <title>Financial Management</title>
</head>
<body>
    <?php include "header.php" ?>
    <div class="container-fluid">
        <div class="row mt-5">
            <!-- Asset Form -->
            <div class="col-lg-4 d-flex justify-content-center align-items-center">
                <div class="card card-e mb-4">
                    <div class="card-body">
                        <h3 class="card-title title-c text-dark">Add Asset</h3>
                        <form action="add_transaction.php" method="post">
                            <input type="hidden" name="type" value="assets">
                            <div class="form-group">
                                <label for="amount">Amount:</label>
                                <input type="number" class="form-control" name="amount" placeholder="Amount" required>
                            </div>
                            <div class="form-group">
                                <label for="category">Category:</label>
                                <select class="form-control" name="category" required>
                                    <option value="current_assets">Current Assets</option>
                                    <option value="non_current_assets">Non-Current Assets</option>
                                    <!-- Add more categories as needed -->
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="date">Date:</label>
                                <input type="date" class="form-control" name="date" required>
                            </div>
                            <div class="form-group">
                                <label for="description">Description:</label>
                                <input type="text" class="form-control" name="description" placeholder="Description">
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary">Add Asset</button>
                                <a href="view_transactions.php?type=assets" class="btn btn-secondary view-inventary">View Assets</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Capital Form -->
            <div class="col-lg-4 d-flex justify-content-center align-items-center">
                <div class="card card-e mb-4">
                    <div class="card-body">
                        <h3 class="card-title title-c text-dark">Add Capital</h3>
                        <form action="add_transaction.php" method="post">
                            <input type="hidden" name="type" value="capital">
                            <div class="form-group">
                                <label for="amount">Amount:</label>
                                <input type="number" class="form-control" name="amount" placeholder="Amount" required>
                            </div>
                            <div class="form-group">
                                <label for="category">Category:</label>
                                <select class="form-control" name="category" required>
                                    <option value="share_capital">Share Capital</option>
                                    <option value="retained_earnings">Retained Earnings</option>
                                    <!-- Add more categories as needed -->
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="date">Date:</label>
                                <input type="date" class="form-control" name="date" required>
                            </div>
                            <div class="form-group">
                                <label for="description">Description:</label>
                                <input type="text" class="form-control" name="description" placeholder="Description">
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary">Add Capital</button>
                                <a href="view_transactions.php?type=capital" class="btn btn-secondary view-inventary">View Capital</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Liabilities Form -->
            <div class="col-lg-4 d-flex justify-content-center align-items-center">
                <div class="card card-e mb-4">
                    <div class="card-body">
                        <h3 class="card-title title-c text-dark">Add Liability</h3>
                        <form action="add_transaction.php" method="post">
                            <input type="hidden" name="type" value="liabilities">
                            <div class="form-group">
                                <label for="amount">Amount:</label>
                                <input type="number" class="form-control" name="amount" placeholder="Amount" required>
                            </div>
                            <div class="form-group">
                                <label for="category">Category:</label>
                                <select class="form-control" name="category" required>
                                    <option value="current_liabilities">Current Liabilities</option>
                                    <option value="non_current_liabilities">Non-Current Liabilities</option>
                                    <!-- Add more categories as needed -->
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="date">Date:</label>
                                <input type="date" class="form-control" name="date" required>
                            </div>
                            <div class="form-group">
                                <label for="description">Description:</label>
                                <input type="text" class="form-control" name="description" placeholder="Description">
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary">Add Liability</button>
                                <a href="view_transactions.php?type=liabilities" class="btn btn-secondary view-inventary">View Liabilities</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Generate Balance Sheet Form -->
        <div class="row mt-5">
            <div class="col-md-2"></div>
            <div class="col-md-8 d-flex justify-content-center">
                <div class="card card-c">
                    <div class="card-body">
                        <h3 class="card-title title-c text-dark">Generate Balance Sheet</h3>
                        <form action="generate_balance_sheet.php" method="post">
                            <div class="form-group">
                                <label for="month">Select Month:</label>
                                <input type="month" class="form-control" name="month" required>
                            </div>
                            <button type="submit" class="btn btn-secondary view-inventary">Generate</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-2"></div>

        </div>
    </div>
 
</body>
</html>
