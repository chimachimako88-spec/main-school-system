@extends('layouts.admin')
@section('tittle', 'edit profile')
<link rel="stylesheet" href="{{asset('admin/profile/edit.css') }}">
@section('content')

<div class="main">

    <div class="header" style="background: none;">
        <h1>Edit Profile</h1>
        <p>Update your personal information and contact details.</p>
    </div>

    <div class="card">

        <div class="card-header">
            <h2>Profile Information</h2>
            <p>Keep your account information up to date.</p>
        </div>

        <div class="card-body">

            <div class="profile-photo-section">

                <img
                    src="https://i.pravatar.cc/200?img=12"
                    class="profile-photo"
                    alt="Profile Photo"
                >

                <div class="photo-info">
                    <h3>Profile Photo</h3>

                    <p>
                        JPG, PNG or WEBP. Maximum size 2MB.
                    </p>

                    <label class="upload-btn">
                        Change Photo
                        <input type="file">
                    </label>
                </div>

            </div>

            <form>

                <div class="form-row">

                    <div class="form-group">
                        <label>First Name</label>
                        <input
                            type="text"
                            value="John"
                        class="input">
                    </div>

                    <div class="form-group">
                        <label>Last Name</label>
                        <input
                            type="text"
                            value="Admin"
                        class="input">
                    </div>

                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label>Email Address</label>
                        <input
                            type="email"
                            value="john.admin@school.edu"
                        class="input">
                    </div>

                    <div class="form-group">
                        <label>Phone Number</label>
                        <input
                            type="text"
                            value="+234 801 234 5678"
                        class="input">
                    </div>

                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label>Gender</label>

                        <select>
                            <option selected>Male</option>
                            <option>Female</option>
                            <option>Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input
                            type="date"
                            value="1990-01-15"
                        class="input">
                    </div>

                </div>

                <div class="form-group">
                    <label>Address</label>

                    <textarea>12 Independence Layout, Enugu, Nigeria</textarea>
                </div>

                <div class="form-group">
                    <label>Emergency Contact</label>

                    <input
                        type="text"
                        value="+234 802 345 6789"
                    class="input">
                </div>

                <div class="actions">

                    <a
                        href="profile.html"
                        class="btn btn-secondary"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Save Changes
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection