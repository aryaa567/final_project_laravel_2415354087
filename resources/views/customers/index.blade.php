@extends('layouts.app')

@section('title','Customers')

@section('content')

<div class="flex-between">

    <div></div>

<button class="btn" onclick="openModal()">
    + Add Data
</button>

</div>

<table>

    <thead>
        <tr>
            <th>Customer ID</th>
            <th>Customer Name</th>
            <th>Email</th>
            <th>Address</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

        <!-- ROW 1 -->
        <tr>

            <td>021423457</td>
            <td>Alice Johnson</td>
            <td>alice@gmail.com</td>
            <td>Swan Street</td>

            <td>
                <span class="badge green">
                    Active
                </span>
            </td>

            <td>

                <div class="dropdown">

                    <i class="fa-solid fa-bars dropbtn"></i>

                    <div class="dropdown-content">

                        <a href="#">
                            <i class="fa-solid fa-key"></i>
                            Active
                        </a>

                        <a href="#">
                            <i class="fa-solid fa-ban"></i>
                            Deactivate
                        </a>

                        <a href="#">
                            <i class="fa-solid fa-pen-to-square"></i>
                            Edit
                        </a>

                        <a href="#" class="delete">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </a>

                    </div>

                </div>

            </td>

        </tr>

        <!-- ROW 2 -->
        <tr>

            <td>021423458</td>
            <td>Bob Smith</td>
            <td>bob@gmail.com</td>
            <td>Maple Avenue</td>

            <td>
                <span class="badge red">
                    Inactive
                </span>
            </td>

            <td>

                <div class="dropdown">

                    <i class="fa-solid fa-bars dropbtn"></i>

                    <div class="dropdown-content">

                        <a href="#">
                            <i class="fa-solid fa-key"></i>
                            Active
                        </a>

                        <a href="#">
                            <i class="fa-solid fa-ban"></i>
                            Deactivate
                        </a>

                        <a href="#">
                            <i class="fa-solid fa-pen-to-square"></i>
                            Edit
                        </a>

                        <a href="#" class="delete">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </a>

                    </div>

                </div>

            </td>

        </tr>

        <!-- ROW 3 -->
        <tr>

            <td>021423459</td>
            <td>Carol White</td>
            <td>carol@gmail.com</td>
            <td>Pine Road</td>

            <td>
                <span class="badge green">
                    Active
                </span>
            </td>

            <td>

                <div class="dropdown">

                    <i class="fa-solid fa-bars dropbtn"></i>

                    <div class="dropdown-content">

                        <a href="#">
                            <i class="fa-solid fa-key"></i>
                            Active
                        </a>

                        <a href="#">
                            <i class="fa-solid fa-ban"></i>
                            Deactivate
                        </a>

                        <a href="#">
                            <i class="fa-solid fa-pen-to-square"></i>
                            Edit
                        </a>

                        <a href="#" class="delete">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </a>

                    </div>

                </div>

            </td>

        </tr>

    </tbody>

</table>
<!-- MODAL -->

<div class="modal-overlay" id="modal">

   <div class="popup">

    <h2 class="modal-title">
        Add Customer
    </h2>

    <form action="/store-customer" method="POST">

        @csrf

        <div class="form-group">

            <label>Customer ID</label>

            <input
                type="text"
                name="customer_id"
                class="input"
                placeholder="Enter your ID"
                required>

        </div>

        <div class="form-group">

            <label>Customer Name</label>

            <input
                type="text"
                name="name"
                class="input"
                placeholder="Enter your name"
                required>

        </div>

        <div class="form-group">

            <label>Email</label>

            <input
                type="email"
                name="email"
                class="input"
                placeholder="Enter your email"
                required>

        </div>

        <div class="form-group">

            <label>Address</label>

            <input
                type="text"
                name="address"
                class="input"
                placeholder="Enter your address"
                required>

        </div>

        <div class="form-group">

            <label>Status</label>

            <select
                name="status"
                class="input"
                required>

                <option value="">
                    Select Status
                </option>

                <option value="Active">
                    Active
                </option>

                <option value="Inactive">
                    Inactive
                </option>

            </select>

        </div>

        <div class="modal-footer">

            <button
                type="button"
                class="cancel-btn"
                onclick="closeModal()">

                Cancel

            </button>

            <button
                type="submit"
                class="submit-btn">

                Submit

            </button>

        </div>

    </form>

</div>

<script>

function openModal() {
    document.getElementById('modal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('modal').style.display = 'none';
}

</script>

@endsection