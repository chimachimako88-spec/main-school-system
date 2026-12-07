@extends('layouts/admin')
@section('title', 'show year')

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#f5f7fb;
    color:#1f2937;
}

.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:250px;
    height:100vh;
    background:#111827;
    padding:24px 15px;
    overflow-y:auto;
}

.logo{
    color:white;
    font-size:23px;
    font-weight:bold;
    padding:0 15px 28px;
}

.menu-title{
    color:#9ca3af;
    font-size:11px;
    margin:20px 15px 8px;
    letter-spacing:1px;
}

.sidebar a{
    display:block;
    color:#d1d5db;
    text-decoration:none;
    padding:12px 15px;
    border-radius:8px;
    margin-bottom:4px;
    font-size:14px;
}

.sidebar a:hover,
.sidebar a.active{
    background:#2563eb;
    color:white;
}

.main{
  width: 100%;
}

.topbar{
    height:70px;
    background:white;
    border-bottom:1px solid #e5e7eb;
    display:flex;
    justify-content:flex-end;
    align-items:center;
    padding:0 30px;
}

.admin{
    display:flex;
    align-items:center;
    gap:12px;
}

.avatar{
    width:40px;
    height:40px;
    border-radius:50%;
    background:#2563eb;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:bold;
}

.content{
    padding:30px;
    max-width:1100px;
}

.page-header{
    margin-bottom:25px;
}

.page-header h1{
    font-size:27px;
    margin-bottom:6px;
}

.page-header p{
    color:#6b7280;
    font-size:14px;
}

.form-card{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:12px;
    padding:28px;
}

.section-title{
    font-size:17px;
    margin-bottom:22px;
    padding-bottom:14px;
    border-bottom:1px solid #e5e7eb;
}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.full{
    grid-column:1/-1;
}

label{
    display:block;
    font-size:14px;
    font-weight:bold;
    margin-bottom:8px;
}

input,
select,
textarea{
    width:100%;
    padding:12px;
    border:1px solid #d1d5db;
    border-radius:7px;
    outline:none;
    background:white;
}

input:focus,
select:focus,
textarea:focus{
    border-color:#2563eb;
}

.readonly{
    background:#f3f4f6;
    color:#2563eb;
    font-weight:bold;
}

.amount-box{
    position:relative;
}

.amount-symbol{
    position:absolute;
    left:12px;
    top:12px;
    color:#6b7280;
}

.amount-input{
    padding-left:30px;
}

.actions{
    display:flex;
    justify-content:flex-end;
    gap:10px;
    margin-top:30px;
    padding-top:20px;
    border-top:1px solid #e5e7eb;
}

.btn{
    border:none;
    border-radius:7px;
    padding:11px 18px;
    text-decoration:none;
    cursor:pointer;
    font-size:14px;
}

.secondary{
    background:#f3f4f6;
    color:#374151;
}

.primary{
    background:#2563eb;
    color:white;
}

@media(max-width:700px){

    .sidebar{
        display:none;
    }

    .main{
        margin-left:0;
    }

    .content{
        padding:20px;
    }

    .form-grid{
        grid-template-columns:1fr;
    }

    .full{
        grid-column:auto;
    }
}

</style>

@section('content')

<main class="main">


<section class="content">

<div class="page-header">

<h1>
    Edit Fee Structure
</h1>

<p>
    Update the fee structure information.
</p>

</div>


<form
    id="editForm"
    class="form-card"
>

<h3 class="section-title">
    Fee Structure Information
</h3>


<div class="form-grid">


<div class="form-group">

<label>
    Structure ID
</label>

<input
    type="text"
    id="structureId"
    class="readonly"
    readonly
>

</div>


<div class="form-group">

<label>
    Academic Year
</label>

<select id="academicYear" required>

<option value="2026/2027">
    2026/2027
</option>

<option value="2025/2026">
    2025/2026
</option>

</select>

</div>


<div class="form-group">

<label>
    Term
</label>

<select id="term" required>

<option value="First Term">
    First Term
</option>

<option value="Second Term">
    Second Term
</option>

<option value="Third Term">
    Third Term
</option>

</select>

</div>


<div class="form-group">

<label>
    Class
</label>

<select id="className" required>

<option value="JSS 1">
    JSS 1
</option>

<option value="JSS 2">
    JSS 2
</option>

<option value="JSS 3">
    JSS 3
</option>

<option value="SS 1">
    SS 1
</option>

<option value="SS 2">
    SS 2
</option>

<option value="SS 3">
    SS 3
</option>

</select>

</div>


<div class="form-group">

<label>
    Fee Category
</label>

<select id="category" required>

<option value="Tuition Fee">
    Tuition Fee
</option>

<option value="Examination Fee">
    Examination Fee
</option>

<option value="Transportation Fee">
    Transportation Fee
</option>

<option value="Sports Fee">
    Sports Fee
</option>

<option value="Library Fee">
    Library Fee
</option>

<option value="ICT Fee">
    ICT Fee
</option>

</select>

</div>


<div class="form-group">

<label>
    Amount
</label>

<div class="amount-box">

<span class="amount-symbol">
    ₦
</span>

<input
    type="number"
    id="amount"
    class="amount-input"
    min="0"
    step="0.01"
    required
>

</div>

</div>


<div class="form-group">

<label>
    Status
</label>

<select id="status">

<option value="Active">
    Active
</option>

<option value="Inactive">
    Inactive
</option>

</select>

</div>


<div class="form-group full">

<label>
    Description
</label>

<textarea
    id="description"
    rows="5"
></textarea>

</div>


</div>


<div class="actions">

<a
    href="fee-structures-index.html"
    class="btn secondary"
>
    Cancel
</a>

<button
    type="submit"
    class="btn primary"
>
    Save Changes
</button>

</div>

</form>

</section>

</main>


<script>

const storageKey =
    "schoolFeeStructures";


const params =
    new URLSearchParams(
        window.location.search
    );


const id =
    Number(params.get("id"));


let structures =
    JSON.parse(
        localStorage.getItem(storageKey)
    ) || [];


const structure =
    structures.find(
        item => item.id === id
    );


if(!structure){

    alert(
        "Fee structure not found."
    );

    window.location.href =
        "fee-structures-index.html";

}


/* LOAD DATA */

document.getElementById(
    "structureId"
).value =
    structure.structureId;


document.getElementById(
    "academicYear"
).value =
    structure.academicYear;


document.getElementById(
    "term"
).value =
    structure.term;


document.getElementById(
    "className"
).value =
    structure.className;


document.getElementById(
    "category"
).value =
    structure.category;


document.getElementById(
    "amount"
).value =
    structure.amount;


document.getElementById(
    "status"
).value =
    structure.status;


document.getElementById(
    "description"
).value =
    structure.description || "";


/* UPDATE */

document
    .getElementById("editForm")
    .addEventListener(
        "submit",
        function(e){

            e.preventDefault();


            const academicYear =
                document.getElementById(
                    "academicYear"
                ).value;


            const term =
                document.getElementById(
                    "term"
                ).value;


            const className =
                document.getElementById(
                    "className"
                ).value;


            const category =
                document.getElementById(
                    "category"
                ).value;


            const amount =
                Number(
                    document.getElementById(
                        "amount"
                    ).value
                );


            const status =
                document.getElementById(
                    "status"
                ).value;


            const description =
                document.getElementById(
                    "description"
                ).value.trim();


            if(
                !academicYear ||
                !term ||
                !className ||
                !category ||
                amount <= 0
            ){

                alert(
                    "Please complete all required fields."
                );

                return;

            }


            const duplicate =
                structures.some(item =>

                    item.id !== id &&

                    item.academicYear === academicYear &&

                    item.term === term &&

                    item.className === className &&

                    item.category === category

                );


            if(duplicate){

                alert(
                    "This fee structure already exists."
                );

                return;

            }


            structure.academicYear =
                academicYear;

            structure.term =
                term;

            structure.className =
                className;

            structure.category =
                category;

            structure.amount =
                amount;

            structure.status =
                status;

            structure.description =
                description;

            structure.updatedAt =
                new Date().toISOString();


            localStorage.setItem(
                storageKey,
                JSON.stringify(structures)
            );


            alert(
                "Fee structure updated successfully."
            );


            window.location.href =
                "fee-structures-show.html?id=" +
                structure.id;

        }
    );

</script>

@endsection