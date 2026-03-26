<div class="modal fade" id="registerModal" tabindex="-1">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title">PG Booking - Student Registration</h5>
<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>

<div class="modal-body">

<form method="POST" action="api/register.php">

<input type="hidden" name="property_id" value="<?= $property['property_id'] ?>">
<input type="hidden" name="pg_name" value="<?= $property['property_name'] ?>">
<div class="row">

<div class="col-md-6 form-group">
<label>Full Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="col-md-6 form-group">
<label>Date of Birth</label>
<input type="date" name="dob" class="form-control" required>
</div>

</div>


<div class="form-group">
<label>Gender</label><br>

<label class="mr-3">
<input type="radio" name="gender" value="male" required> Male
</label>

<label>
<input type="radio" name="gender" value="female"> Female
</label>
</div>


<div class="row">

<div class="col-md-6 form-group">
<label>Contact Number</label>
<input type="text" name="contact" class="form-control" required>
</div>

<div class="col-md-6 form-group">
<label>Parent Number</label>
<input type="text" name="parent_number" class="form-control" required>
</div>

</div>

<div class="form-group">
<label>Email Address</label>
<input type="email" name="email" class="form-control" required>
</div>


<div class="form-group">
<label>Address</label>
<textarea name="address" class="form-control" rows="2" required></textarea>
</div>


<div class="row">

<div class="col-md-6 form-group">
<label>College Name</label>
<input type="text" name="college_name" class="form-control" required>
</div>

<div class="col-md-6 form-group">
<label>Aadhar Number</label>
<input type="text" name="aadhar" class="form-control" required>
</div>

</div>


<hr>

<h5>Payment Details</h5>

<div class="form-group">

<label>Deposit Amount</label>

<input type="text" name="deposit_amount" value="1000" class="form-control" readonly>

</div>


<div class="form-group">

<label>Select Payment Method</label>

<select name="payment_method" class="form-control" id="payment_method" required>

<option value="">Select Payment Method</option>
<option value="UPI">UPI</option>
<option value="Card">Card</option>
<option value="Cash">Cash</option>

</select>

</div>


<div class="form-group" id="upi_section" style="display:none">

<label>UPI ID</label>

<input 
type="text" 
name="upi_id" 
class="form-control"
pattern="^[a-zA-Z0-9._-]{2,256}@[a-zA-Z]{2,64}$"
placeholder="example@upi"
required>

</div>


<div class="form-group" id="card_section" style="display:none">

<label>Card Number</label>

<input 
type="text"
name="card_number"
class="form-control"
maxlength="16"
pattern="[0-9]{15,16}"
placeholder="Enter card number"
>
</div>


<button type="submit" class="btn btn-success btn-block">

Confirm Booking

</button>

</form>

</div>

</div>
</div>
</div>

<script>

document.getElementById("payment_method").addEventListener("change", function(){

let method = this.value;

document.getElementById("upi_section").style.display = "none";
document.getElementById("card_section").style.display = "none";

if(method === "UPI"){
document.getElementById("upi_section").style.display = "block";
}

if(method === "Card"){
document.getElementById("card_section").style.display = "block";
}

});

</script>