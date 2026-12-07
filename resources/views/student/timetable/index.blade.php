@extends('layouts/student')
@section('tittle', 'exam section')
<link rel="stylesheet" href="{{asset('admin/exam-session/index.css') }}">
@section('content')


<main class="main">

  <div class="page-header">
    <div>
      <h1>Exam Sessions</h1>
      <p class="subtitle">Manage scheduled sittings for each exam.</p>
    </div>
    <a href="create.html" class="btn btn-primary">+ New Session</a>
  </div>

  <div class="toolbar">
    <input type="search" data-search-table="#scheduleTable" placeholder="Search subject, teacher, or room..."
      aria-label="Search timetable">
    <select>
      <option value="">All statuses</option>
      <option value="scheduled">Scheduled</option>
      <option value="ongoing">Ongoing</option>
      <option value="completed">Completed</option>
      <option value="cancelled">Cancelled</option>
    </select>
  </div>
 <table id="scheduleTable" class="schedule-table">


                <!-- TABLE HEADER -->

                <thead>

                    <tr>

                        <th>
                            Period / Time
                        </th>

                        <th>
                            Monday
                        </th>

                        <th>
                            Tuesday
                        </th>

                        <th>
                            Wednesday
                        </th>

                        <th>
                            Thursday
                        </th>

                        <th>
                            Friday
                        </th>

                    </tr>

                </thead>



                <tbody>


                    <!-- PERIOD 1 -->

                    <tr>

                        <td class="period">

                            <span class="period-number">
                                Period 1
                            </span>

                            <span class="period-time">
                                8:00 AM - 8:40 AM
                            </span>

                        </td>


                        <td class="math">

                            <div class="subject">
                                Mathematics
                            </div>

                            <div class="teacher">
                                Mr. John Doe
                            </div>

                            <div class="room">
                                Room 101
                            </div>

                        </td>


                        <td class="english">

                            <div class="subject">
                                English Language
                            </div>

                            <div class="teacher">
                                Mrs. Jane Smith
                            </div>

                            <div class="room">
                                Room 102
                            </div>

                        </td>


                        <td class="science">

                            <div class="subject">
                                Basic Science
                            </div>

                            <div class="teacher">
                                Mr. Mark Wilson
                            </div>

                            <div class="room">
                                Science Lab
                            </div>

                        </td>


                        <td class="social">

                            <div class="subject">
                                Social Studies
                            </div>

                            <div class="teacher">
                                Mrs. Sarah James
                            </div>

                            <div class="room">
                                Room 104
                            </div>

                        </td>


                        <td class="computer">

                            <div class="subject">
                                Computer Studies
                            </div>

                            <div class="teacher">
                                Mrs. Emily Davis
                            </div>

                            <div class="room">
                                ICT Lab
                            </div>

                        </td>

                    </tr>



                    <!-- PERIOD 2 -->

                    <tr>

                        <td class="period">

                            <span class="period-number">
                                Period 2
                            </span>

                            <span class="period-time">
                                8:40 AM - 9:20 AM
                            </span>

                        </td>


                        <td class="english">

                            <div class="subject">
                                English Language
                            </div>

                            <div class="teacher">
                                Mrs. Jane Smith
                            </div>

                            <div class="room">
                                Room 102
                            </div>

                        </td>


                        <td class="math">

                            <div class="subject">
                                Mathematics
                            </div>

                            <div class="teacher">
                                Mr. John Doe
                            </div>

                            <div class="room">
                                Room 101
                            </div>

                        </td>


                        <td class="computer">

                            <div class="subject">
                                Computer Studies
                            </div>

                            <div class="teacher">
                                Mrs. Emily Davis
                            </div>

                            <div class="room">
                                ICT Lab
                            </div>

                        </td>


                        <td class="science">

                            <div class="subject">
                                Basic Science
                            </div>

                            <div class="teacher">
                                Mr. Mark Wilson
                            </div>

                            <div class="room">
                                Science Lab
                            </div>

                        </td>


                        <td class="math">

                            <div class="subject">
                                Mathematics
                            </div>

                            <div class="teacher">
                                Mr. John Doe
                            </div>

                            <div class="room">
                                Room 101
                            </div>

                        </td>

                    </tr>



                    <!-- PERIOD 3 -->

                    <tr>

                        <td class="period">

                            <span class="period-number">
                                Period 3
                            </span>

                            <span class="period-time">
                                9:20 AM - 10:00 AM
                            </span>

                        </td>


                        <td class="science">

                            <div class="subject">
                                Basic Science
                            </div>

                            <div class="teacher">
                                Mr. Mark Wilson
                            </div>

                            <div class="room">
                                Science Lab
                            </div>

                        </td>


                        <td class="computer">

                            <div class="subject">
                                Computer Studies
                            </div>

                            <div class="teacher">
                                Mrs. Emily Davis
                            </div>

                            <div class="room">
                                ICT Lab
                            </div>

                        </td>


                        <td class="english">

                            <div class="subject">
                                English Language
                            </div>

                            <div class="teacher">
                                Mrs. Jane Smith
                            </div>

                            <div class="room">
                                Room 102
                            </div>

                        </td>


                        <td class="math">

                            <div class="subject">
                                Mathematics
                            </div>

                            <div class="teacher">
                                Mr. John Doe
                            </div>

                            <div class="room">
                                Room 101
                            </div>

                        </td>


                        <td class="social">

                            <div class="subject">
                                Social Studies
                            </div>

                            <div class="teacher">
                                Mrs. Sarah James
                            </div>

                            <div class="room">
                                Room 104
                            </div>

                        </td>

                    </tr>



                    <!-- BREAK -->

                    <tr>

                        <td class="period">

                            <span class="period-number">
                                Break
                            </span>

                            <span class="period-time">
                                10:00 AM - 10:20 AM
                            </span>

                        </td>


                        <td colspan="5" class="break">

                            ☕ BREAK TIME

                        </td>

                    </tr>



                    <!-- PERIOD 4 -->

                    <tr>

                        <td class="period">

                            <span class="period-number">
                                Period 4
                            </span>

                            <span class="period-time">
                                10:20 AM - 11:00 AM
                            </span>

                        </td>


                        <td class="computer">

                            <div class="subject">
                                Computer Studies
                            </div>

                            <div class="teacher">
                                Mrs. Emily Davis
                            </div>

                            <div class="room">
                                ICT Lab
                            </div>

                        </td>


                        <td class="science">

                            <div class="subject">
                                Basic Science
                            </div>

                            <div class="teacher">
                                Mr. Mark Wilson
                            </div>

                            <div class="room">
                                Science Lab
                            </div>

                        </td>


                        <td class="social">

                            <div class="subject">
                                Social Studies
                            </div>

                            <div class="teacher">
                                Mrs. Sarah James
                            </div>

                            <div class="room">
                                Room 104
                            </div>

                        </td>


                        <td class="civic">

                            <div class="subject">
                                Civic Education
                            </div>

                            <div class="teacher">
                                Mr. Paul Brown
                            </div>

                            <div class="room">
                                Room 103
                            </div>

                        </td>


                        <td class="english">

                            <div class="subject">
                                English Language
                            </div>

                            <div class="teacher">
                                Mrs. Jane Smith
                            </div>

                            <div class="room">
                                Room 102
                            </div>

                        </td>

                    </tr>



                    <!-- PERIOD 5 -->

                    <tr>

                        <td class="period">

                            <span class="period-number">
                                Period 5
                            </span>

                            <span class="period-time">
                                11:00 AM - 11:40 AM
                            </span>

                        </td>


                        <td class="civic">

                            <div class="subject">
                                Civic Education
                            </div>

                            <div class="teacher">
                                Mr. Paul Brown
                            </div>

                            <div class="room">
                                Room 103
                            </div>

                        </td>


                        <td class="math">

                            <div class="subject">
                                Mathematics
                            </div>

                            <div class="teacher">
                                Mr. John Doe
                            </div>

                            <div class="room">
                                Room 101
                            </div>

                        </td>


                        <td class="science">

                            <div class="subject">
                                Basic Science
                            </div>

                            <div class="teacher">
                                Mr. Mark Wilson
                            </div>

                            <div class="room">
                                Science Lab
                            </div>

                        </td>


                        <td class="computer">

                            <div class="subject">
                                Computer Studies
                            </div>

                            <div class="teacher">
                                Mrs. Emily Davis
                            </div>

                            <div class="room">
                                ICT Lab
                            </div>

                        </td>


                        <td class="math">

                            <div class="subject">
                                Mathematics
                            </div>

                            <div class="teacher">
                                Mr. John Doe
                            </div>

                            <div class="room">
                                Room 101
                            </div>

                        </td>

                    </tr>



                    <!-- PERIOD 6 -->

                    <tr>

                        <td class="period">

                            <span class="period-number">
                                Period 6
                            </span>

                            <span class="period-time">
                                11:40 AM - 12:20 PM
                            </span>

                        </td>


                        <td class="social">

                            <div class="subject">
                                Social Studies
                            </div>

                            <div class="teacher">
                                Mrs. Sarah James
                            </div>

                            <div class="room">
                                Room 104
                            </div>

                        </td>


                        <td class="science">

                            <div class="subject">
                                Basic Science
                            </div>

                            <div class="teacher">
                                Mr. Mark Wilson
                            </div>

                            <div class="room">
                                Science Lab
                            </div>

                        </td>


                        <td class="math">

                            <div class="subject">
                                Mathematics
                            </div>

                            <div class="teacher">
                                Mr. John Doe
                            </div>

                            <div class="room">
                                Room 101
                            </div>

                        </td>


                        <td class="english">

                            <div class="subject">
                                English Language
                            </div>

                            <div class="teacher">
                                Mrs. Jane Smith
                            </div>

                            <div class="room">
                                Room 102
                            </div>

                        </td>


                        <td class="computer">

                            <div class="subject">
                                Computer Studies
                            </div>

                            <div class="teacher">
                                Mrs. Emily Davis
                            </div>

                            <div class="room">
                                ICT Lab
                            </div>

                        </td>

                    </tr>



                    <!-- PERIOD 7 -->

                    <tr>

                        <td class="period">

                            <span class="period-number">
                                Period 7
                            </span>

                            <span class="period-time">
                                12:20 PM - 1:00 PM
                            </span>

                        </td>


                        <td class="english">

                            <div class="subject">
                                English Language
                            </div>

                            <div class="teacher">
                                Mrs. Jane Smith
                            </div>

                            <div class="room">
                                Room 102
                            </div>

                        </td>


                        <td class="civic">

                            <div class="subject">
                                Civic Education
                            </div>

                            <div class="teacher">
                                Mr. Paul Brown
                            </div>

                            <div class="room">
                                Room 103
                            </div>

                        </td>


                        <td class="computer">

                            <div class="subject">
                                Computer Studies
                            </div>

                            <div class="teacher">
                                Mrs. Emily Davis
                            </div>

                            <div class="room">
                                ICT Lab
                            </div>

                        </td>


                        <td class="social">

                            <div class="subject">
                                Social Studies
                            </div>

                            <div class="teacher">
                                Mrs. Sarah James
                            </div>

                            <div class="room">
                                Room 104
                            </div>

                        </td>


                        <td class="science">

                            <div class="subject">
                                Basic Science
                            </div>

                            <div class="teacher">
                                Mr. Mark Wilson
                            </div>

                            <div class="room">
                                Science Lab
                            </div>

                        </td>

                    </tr>


                </tbody>

            </table>

</main>

</body>
</html>
@endsection