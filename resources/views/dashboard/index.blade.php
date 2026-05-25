@extends('layouts.app')

@section('content')

<div style="display:flex; justify-content:end;">

    <button class="btn">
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

        <tr>
            <td>021423457</td>
            <td>Alice Johnson</td>
            <td>alice@gmail.com</td>
            <td>Swan Street</td>
            <td>
                <span class="badge active-status">
                    Active
                </span>
            </td>
            <td>☰</td>
        </tr>

        <tr>
            <td>021423458</td>
            <td>Bob Smith</td>
            <td>bob@gmail.com</td>
            <td>Maple Avenue</td>
            <td>
                <span class="badge inactive-status">
                    Inactive
                </span>
            </td>
            <td>☰</td>
        </tr>

        <tr>
            <td>021423459</td>
            <td>Carol White</td>
            <td>carol@gmail.com</td>
            <td>Pine Road</td>
            <td>
                <span class="badge active-status">
                    Active
                </span>
            </td>
            <td>☰</td>
        </tr>

    </tbody>

</table>

@endsection