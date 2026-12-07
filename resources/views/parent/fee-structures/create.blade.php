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
    top:0;
    left:0;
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
    background:#2563eb;
    color:white;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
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

.form-group label{
    display:block;
    font-size:14px;
    font-weight:bold;
    margin-bottom:8px;
}

.required{
    color:#dc2626;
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

.info-box{
    background:#eff6ff;
    border:1px solid #bfdbfe;
    color:#1e40af;
    padding:15px;
    border-radius:8px;
    margin-bottom:25px;
    line-height:1.6;
    font-size:14px;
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
    Create Fee Structure
</h1>

<p>
    Assign a fee category and amount to a class.
</p>

</div>


<form
    id="structureForm"
    class="form-card"
>


<h3 class="section-title">
    Fee Structure Information
</h3>


<div class="info-box">

<strong>How it works</strong><br>

Select the academic year, term, class and fee category,
then enter the amount students in that class should pay.

</div>


<div class="form-grid">


<div class="form-group">

<label>
    Academic Year
    <span class="required">*</span>
</label>

<select id="academicYear" required>

<option value="">
    Select Academic Year
</option>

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
    <span class="required">*</span>
</label>

<select id="term" required>

<option value="">
    Select Term
</option>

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
    <span class="required">*</span>
</label>

<select id="className" required>

<option value="">
    Select Class
</option>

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
    <span class="required">*</span>
</label>

<select id="category" required>

<option value="">
    Select Fee Category
</option>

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
    <span class="required">*</span>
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
    placeholder="50000"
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
    placeholder="Add notes about this fee structure..."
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
    Create Fee Structure
</button>

</div>


</form>

</section>

</main>


<script>

const storageKey =
    "schoolFeeStructures";


function getStructures(){

    return JSON.parse(
        localStorage.getItem(storageKey)
    ) || [];

}


function saveStructures(data){

    localStorage.setItem(
        storageKey,
        JSON.stringify(data)
    );

}


function generateStructureId(){

    const structures =
        getStructures();

    let highest = 0;


    structures.forEach(item => {

        const number =
            parseInt(
                item.structureId
                    .replace("FS-","")
            );


        if(
            !isNaN(number) &&
            number > highest
        ){

            highest = number;

        }

    });


    return "FS-" +
        String(
            highest + 1
        ).padStart(3,"0");

}


document
    .getElementById("structureForm")
    .addEventListener(
        "submit",
        function(e){

            e.preventDefault();


            const academicYear =
                document
                    .getElementById("academicYear")
                    .value;


            const term =
                document
                    .getElementById("term")
                    .value;


            const className =
                document
                    .getElementById("className")
                    .value;


            const category =
                document
                    .getElementById("category")
                    .value;


            const amount =
                Number(
                    document
                        .getElementById("amount")
                        .value
                );


            const status =
                document
                    .getElementById("status")
                    .value;


            const description =
                document
                    .getElementById("description")
                    .value
                    .trim();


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


            const structures =
                getStructures();


            /*
                Prevent the same fee category
                from being assigned twice to
                the same class, year and term.
            */

            const duplicate =
                structures.some(item =>

                    item.academicYear === academicYear &&
                    item.term === term &&
                    item.className === className &&
                    item.category === category

                );


            if(duplicate){

                alert(
                    "This fee structure already exists for the selected class, academic year and term."
                );

                return;

            }


            const newStructure = {

                id:Date.now(),

                structureId:
                    generateStructureId(),

                academicYear:
                    academicYear,

                term:
                    term,

                className:
                    className,

                category:
                    category,

                amount:
                    amount,

                status:
                    status,

                description:
                    description,

                createdAt:
                    new Date().toISOString()

            };


            structures.push(
                newStructure
            );


            saveStructures(
                structures
            );


            alert(
                "Fee structure created successfully."
            );


            window.location.href =
                "fee-structures-show.html?id=" +
                newStructure.id;

        }
    );

</script>

@endsection