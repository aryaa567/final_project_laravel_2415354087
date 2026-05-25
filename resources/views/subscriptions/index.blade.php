@extends('layouts.app')

@section('title','Subscriptions')

@section('content')

<div class="flex">
<h2>Subscriptions</h2>

<button class="btn">
+ Add Data
</button>
</div>

<table>

<thead>
<tr>
<th>Customer</th>
<th>Service</th>
<th>Status</th>
</tr>
</thead>

<tbody>

<tr>
<td>Alice</td>
<td>Service A</td>
<td>
<span class="badge green">
Active
</span>
</td>
</tr>

<tr>
<td>Bob</td>
<td>Service B</td>
<td>
<span class="badge red">
Inactive
</span>
</td>
</tr>

</tbody>

</table>

@endsection