<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ClassSubjectModel;
use App\Models\WeekModel;
use App\Models\ClassSubjectTimetable;


class CalenderController extends Controller
{
    public function MyCalender()
    {

        $result = [];
        $getRecord = ClassSubjectModel::MySubject(Auth::user()->class_id);
        foreach ($getRecord as $value) {
            $datas['name'] = $value->subject_name;
            $getWeek = WeekModel::getRecord();
            $week = [];
            foreach ($getWeek as $valuew) {
                $dataW = array();
                $dataW['week_name'] = $valuew->name;
                $dataW['full_calendar_day'] = $valuew->full_calendar_day;
                $ClassSubject = ClassSubjectTimetable::getRecordClassSubject($value->class_id, $value->subject_id, $valuew->id);
                if (!empty($ClassSubject)) {
                    $dataW['start_time'] = $ClassSubject->start_time;
                    $dataW['end_time'] = $ClassSubject->end_time;
                    $dataW['room_number'] = $ClassSubject->room_number;
                    $week[] = $dataW;
                }
            }
            $datas['week'] = $week;
            $result[] = $datas;
        }
        $data['getMyTimtable'] = $result;
        $data['header_title'] = 'My Calender';
        return view('student.my_calender', $data);
    }
}
