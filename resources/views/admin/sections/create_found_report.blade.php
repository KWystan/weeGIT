@extends('admin.admin_sidebar')

@section('content')
<a href=" {{ route('admin.reports') }} ">Back</a><h1>FOUND REPORT</h1>
<form method="POST" action="{{ route('admin.reports.submit') }}" enctype="multipart/form-data">
    @csrf
    <label>Found By:</label>
    <input type="text" name="found_by" id="found_by" placeholder="Fullname" value="USER00001"><br>

    <label>Item Type:</label>
    <input type="text" name="item_type" id="item_type" placeholder="Item type"><br>

    <label>Item Name:</label>
    <input type="text" name="item_name" id="item_name" placeholder="Item name"><br>

    <label>Area Found:</label>
    <input type="text" name="area_found" id="area_found" placeholder="Location found"><br>

    <label>Date Found:</label>
    <input type="date" name="date_found" id="date_found"><br>

    <label>Description:</label><br>
    <textarea name="description" id="description" placeholder="Enter description..."></textarea><br>

    <label>Contact No:</label>
    <input type="text" name="contact_no" id="contact_no" placeholder="Contact number"><br>

    <label>Item Category:</label><br>
    <select name="item_category" id="item_category">
        <option value="">Category</option>
        <option value="Electronics">Electronics</option>
        <option value="Clothing">Clothing</option>
        <option value="Accessories">Accessories</option>
    </select><br>

    <label>Add Image 1:</label>
    <input type="file" name="images[]" id="image1" accept="image/*">

    <label>Add Image 2:</label>
    <input type="file" name="images[]" id="image2" accept="image/*"><br>    

    <button type="submit">Submit Report</button>
</form>
@endsection