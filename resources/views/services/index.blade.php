@extends('layouts.app')

@section('title','Services')

@section('content')

<div class="flex">
<h2>Services</h2>

<button class="btn">
+ Add Data
</button>
</div>

<table>

<thead>
<tr>
<th>Service Name</th>
<th>Price</th>
<th>Status</th>
</tr>
</thead>

<tbody>

<tr>
<td>Service A</td>
<td>Rp500.000</td>
<td>
<span class="badge green">
Active
</span>
</td>
</tr>

<tr>
<td>Service B</td>
<td>Rp700.000</td>
<td>
<span class="badge green">
Active
</span>
</td>
</tr>

</tbody>

</table>

@endsection