@extends('layouts.admin')
@section('tittle','change password')
<link rel="stylesheet" href="{{ asset('admin/profile/changePass.css') }}">
@section('content')

<div class="main">

    <div class="header" style="background: none;">
        <h1>Change Password</h1>
        <p>Update your account password to keep your account secure.</p>
    </div>

    <div class="card">

        <div class="card-header">
            <h2>Password Security</h2>
            <p>Choose a strong password that you don't use elsewhere.</p>
        </div>

        <div class="card-body">

            <form>

                <div class="form-group">

                    <label>Current Password</label>

                    <div class="password-box">

                        <input
                            type="password"
                            placeholder="Enter current password"
                        >

                        <button
                            type="button"
                            class="show"
                        >
                            Show
                        </button>

                    </div>

                </div>
                 
                <div class="joint">
                <div class="form-group">

                    <label>New Password</label>

                    <div class="password-box">

                        <input
                            type="password"
                            placeholder="Enter new password"
                        >

                        <button
                            type="button"
                            class="show"
                        >
                            Show
                        </button>

                    </div>

                    <p class="help">
                        Use at least 8 characters with a combination
                        of letters, numbers and symbols.
                    </p>

                </div>

                <div class="form-group">

                    <label>Confirm New Password</label>

                    <div class="password-box">

                        <input
                            type="password"
                            placeholder="Confirm new password"
                        >

                        <button
                            type="button"
                            class="show"
                        >
                            Show
                        </button>

                    </div>
                     <p class="help">
                       Type the same New Password
                    </p>

                </div>
               </div>
                <div class="password-rules">

                    <h3>Password requirements</h3>

                    <ul>
                        <li>At least 8 characters</li>
                        <li>At least one uppercase letter</li>
                        <li>At least one lowercase letter</li>
                        <li>At least one number</li>
                        <li>At least one special character</li>
                    </ul>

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
                        Update Password
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection