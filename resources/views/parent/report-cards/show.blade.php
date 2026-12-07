@extends('layouts/parent')
@section('tittle', 'Student report card')
<link rel="stylesheet" href="{{ asset('admin/report-cards/show.css') }}">
 
@section('content')
  <main class="main">
      <div class="page-header">
      <div>
        <h1>Report card</h1>
      </div>
      <div style="display:flex; gap:8px;">
        <a href="report-card-edit.html" class="btn">back to report cards</a>
        <button class="btn no-print" onclick="window.print()">Print</button>
        <button class="btn btn-danger" style="background-color: blue; color: #fff">Download card</button>
      </div>
    </div>
    <div class="card">
       <div class="cards">
      <div class="cad">
        <div class="logo">
          <img src="{{ asset('image/cs.png') }}" alt="">
        </div>
        <div class="note">
          <span class="h4">Bishop Juwle High School</span>
          <span class="h5">Gimbia street, Abuja, Nigeria</span>
          <span class="p">tel: 0880078181</span>
        </div>
      </div>
      <div class="cad">
        <span class="h3">Report Card</span>
        <span class="p">2025/2026 Academic year</span>
      </div>
     </div>
      <div class="detail-header">
        <div class="mainInfo">
        <div class="avatar">
          <img src="{{asset('image/traknobang.jpg') }}" alt="">
        </div>
        <div class="assignInfo">
          <div class="cadd">
            <span class="head">Student Name : </span>
            <span class="head">admission No : </span>
            <span class="head">Class : </span>
            <span class="head">Term : </span>
            <span class="head">Class Sponsor : </span>
          </div>
          <div class="cadd">
            <span class="data">Chimako Chima</span>
            <span class="data">STU2026001</span>
            <span class="data">12thGrade</span>
            <span class="data">First Semester</span>
            <span class="data">AA Louise Leeco</span>
          </div>
        </div>
        </div>
        <div class="assignInfo">
           <div class="cadd">
            <span class="head">Date of birth : </span>
            <span class="head">Gender : </span>
            <span class="head">Academic Year : </span>
            <span class="head">Gaurdian : </span>
            <span class="head">Attendance : </span>
          </div>
          <div class="cadd">
            <span class="data">May 10 2014</span>
            <span class="data">Male</span>
            <span class="data">2025/2026</span>
            <span class="data">Paul Chima</span>
            <span class="data">92%</span>
          </div>
        </div>
      </div>

      <div class="card-body">
        <h2>Subject Performance</h2>
        <table class="data-table ten" >
          <thead>
            <tr>
              <th>#</th>
              <th class="zero">Subject</th>
              <th class="num one">CA (40)</th>
              <th class="num two">Exam (60)</th>
              <th class="num three">Total (100)</th>
              <th class="num four">Grade</th>
              <th>Remark</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>Mathematics</td>
              <td class="num">32</td>
              <td class="num">55</td>
              <td class="num">87</td>
              <td class="num"><span class="badge badge-success">A</span></td>
              <td>Excellent</td>
            </tr>
            <tr>
              <td>2</td>
              <td>English Language</td>
              <td class="num">28</td>
              <td class="num">47</td>
              <td class="num">75</td>
              <td class="num"><span class="badge badge-neutral">B</span></td>
              <td>Very good</td>
            </tr>
            <tr>
              <td>3</td>
              <td>Biology</td>
              <td class="num">26</td>
              <td class="num">43</td>
              <td class="num">69</td>
              <td class="num"><span class="badge badge-warning">C</span></td>
              <td>Good</td>
            </tr>
            <tr>
              <td>4</td>
              <td>Physics</td>
              <td class="num">24</td>
              <td class="num">40</td>
              <td class="num">64</td>
              <td class="num"><span class="badge badge-warning">C</span></td>
              <td>Good</td>
            </tr>
             <tr>
              <td>5</td>
              <td>Chemistry</td>
              <td class="num">24</td>
              <td class="num">40</td>
              <td class="num">64</td>
              <td class="num"><span class="badge badge-warning">C</span></td>
              <td>Good</td>
            </tr>
             <tr>
              <td>6</td>
              <td>Geography</td>
              <td class="num">24</td>
              <td class="num">40</td>
              <td class="num">64</td>
              <td class="num"><span class="badge badge-warning">C</span></td>
              <td>Good</td>
            </tr>
             <tr>
              <td>7</td>
              <td>Literature</td>
              <td class="num">24</td>
              <td class="num">40</td>
              <td class="num">64</td>
              <td class="num"><span class="badge badge-warning">C</span></td>
              <td>Good</td>
            </tr>
             <tr>
              <td>8</td>
              <td>History</td>
              <td class="num">24</td>
              <td class="num">40</td>
              <td class="num">64</td>
              <td class="num"><span class="badge badge-warning">C</span></td>
              <td>Good</td>
            </tr>
          </tbody>
        </table>

        <div class="detail-grid">
            <div class="sum">
            <h2>Grade Scale</h2>
            <table class="kv-table">
              <thead>
                <tr>
                  <th>Score Range</th>
                  <th>Grade</th>
                  <th>Remark</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>70-100</td>
                  <td>A</td>
                  <td>Excellent</td>
                </tr>
                 <tr>
                  <td>70-100</td>
                  <td>A</td>
                  <td>Excellent</td>
                </tr> <tr>
                  <td>70-100</td>
                  <td>A</td>
                  <td>Excellent</td>
                </tr> <tr>
                  <td>70-100</td>
                  <td>A</td>
                  <td>Excellent</td>
                </tr> <tr>
                  <td>70-100</td>
                  <td>A</td>
                  <td>Excellent</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div>
           <div class="sum">
            <h2>Summmary</h2>
            <table class="kv-table">
              <tr>
                <td class="k">Total Subjects</td>
                <td class="v">8</td>
              </tr>
              <tr>
                <td class="k">Total core</td>
                <td class="v">646/800</td>
              </tr>
              <tr>
                <td class="k">Average Score</td
                ><td class="v">80.75</td>
              </tr>
              <tr>
                <td class="k">Overall Grade</td>
                <td class="v">A</td>
              </tr>
              <tr>
                <td class="k">Position in class</td>
                <td class="v">3rd</td>
              </tr>
              <tr>
                <td class="k">Position in Grade</td>
                <td class="v">12th</td>
              </tr>
                <tr>
                <td class="k">conduct</td>
                <td class="v">Good</td>
              </tr>
            </table>
          </div>
          </div>
        </div>
        <div class="remarkTeacher">
          <h2>Class Teacher's Remark</h2>
          <p>Chima has a very good conduct and he also academically hardworking</p>
        </div>
        <div class="sign">
          <div class="teacher">
            <p>Class Sponsor</p>
            <div class="line"></div>
            <span class="p">AA Louise Leeco</p>
          </div>
          <div class="stamp">
            <img width="50%" src="{{ asset('image/trial logo.png') }}" alt="">
          </div>
          <div class="principal">
            <p>Principal's Signature</p>
            <div class="line"></div>
            <span class="p">AAron Zoelegay</p>
          </div>
        </div>
      </div>
    </div>
  </main>


@endsection