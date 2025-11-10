<?php
    session_start();


    $id = $_GET['id'];

?>


<!-- Add Product Modal -->
<div class="modal fade" id="viewOrderModal" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-labelledby="viewOrderModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="viewOrderModalLabel">Manage Order <?= $id ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body p-0">

        <!-- Order Header --> 
        <div class="m-4">
            <div class="page-header d-flex align-items-center">
                <h3 class="mb-0" style="text-decoration: underline; font-weight: bold" id="orderReferenceHeader"></h3>

                <div class="ms-auto d-flex align-items-center gap-2">
                    Status: 
                    <span name="orderStatus" id="orderStatus"></span>
                    <div class="vr mx-2"></div>
                    <button class="btn btn-success btn-md" data-bs-toggle="modal" data-bs-target="#acceptOrderModal">
                        <span> Accept</span>
                    </button>
                    <button class="btn btn-danger btn-md" data-bs-toggle="modal" data-bs-target="#rejectOrderModal">
                        <span> Reject</span>
                    </button>
                </div>
            </div>
        </div>   

        <!-- Order Information --> 

        <div class="mx-4">
          <div class="row g-4">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6">
              <!-- Student Info -->
              <div>
                <h5 class="fw-bold mb-3">Student Information</h5>
                <hr class="mb-4">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="mb-3 position-relative">
                            <label for="studentName" class="form-label fw-semibold">Full Name</label>
                            <input type="text" class="form-control shadow-sm" name="studentName" id="studentName" value="" readonly>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-3 position-relative">
                            <label for="studentEmail" class="form-label fw-semibold">Email Address</label>
                            <input type="text" class="form-control shadow-sm" name="studentEmail" id="studentEmail" value="" readonly>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-sm-6 col-md-6 col-lg-6">
                        <div class="mb-3 position-relative">
                            <label for="studenSRCODE" class="form-label fw-semibold">SR Code</label>
                            <input type="text" class="form-control shadow-sm" name="studenSRCODE" id="studenSRCODE" value="" readonly>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-6">
                        <div class="mb-3 position-relative">
                            <label for="studentMobile" class="form-label fw-semibold">Mobile Number</label>
                            <input type="text" class="form-control shadow-sm" name="studentMobile" id="studentMobile" value="" readonly>
                        </div>
                    </div>
                </div>
              </div>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6">
              <!-- Order Info --> 
              <div>
                <h5 class="fw-bold mb-3">Order Information</h5>
                <hr class="mb-4">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="mb-3 position-relative">
                            <label for="orderReference" class="form-label fw-semibold">Order Reference</label>
                            <input type="text" class="form-control shadow-sm" name="orderReference" id="orderReference" readonly>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-3 position-relative">
                            <label for="orderDate" class="form-label fw-semibold">Order Date</label>
                            <input type="text" class="form-control shadow-sm" name="orderDate" id="orderDate" readonly>
                        </div>
                    </div>
                    <!-- <div class="col-md-4">
                        <div class="mb-3 position-relative">
                            <label for="orderStatus" class="form-label fw-semibold">Status</label>
                            <span class="badge bg-warning text-dark" name="orderStatus">Pending</span>
                        </div>
                    </div> -->
                </div>
                <div class="row g-4">
                    <div class="col-sm-12 col-md-12 col-lg-4">
                        <div class="mb-3 position-relative">
                            <label for="orderPaymentType" class="form-label fw-semibold">Payment Type</label>
                            <input type="text" class="form-control shadow-sm" name="orderPaymentType" id="orderPaymentType" readonly>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-4">
                        <div class="mb-3 position-relative">
                            <label for="orderAmount" class="form-label fw-semibold">Total Amount</label>
                            <input type="text" class="form-control shadow-sm" name="orderAmount" id="orderAmount" readonly>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-4">
                        <div class="mb-3 position-relative">
                            <label for="orderPaymentStatus" class="form-label fw-semibold">Payment Status</label>
                            <input type="text" class="form-control shadow-sm" name="orderPaymentStatus" id="orderPaymentStatus" readonly>
                        </div>
                    </div>
                </div>
              </div>
            </div> 
          </div>


            <!-- Products -->
            <div>
              <h5 class="fw-bold mb-3 mt-3">Product Details</h5>
              <hr class="mb-4">
              <!-- Products -->
              <div class="row g-4 mx-1">

              </div>
            </div>
        </div>



      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-md" data-bs-dismiss="modal">Back</button>
      </div>
      
    </div>
  </div>
</div>
