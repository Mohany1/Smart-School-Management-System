<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassModel;
use App\Models\SettingModel;
use App\Models\StudentAddFessModel;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Stripe\Stripe;
use Illuminate\Support\Facades\Auth;

class FessCollectionController extends Controller
{
    public function collect_fess(Request $request)
    {
        $data['getClass'] = ClassModel::getClass();
        if (!empty($request->all())) {
            $data['getRecord'] = User::getCollectFessStudent();
        }
        $data['header_title'] = 'Fess Collection';
        return view('admin.fess_collection.collect_fess', $data);
    }

    public function AddCollectFess($student_id)
    {
        $data['getFess'] = StudentAddFessModel::getFess($student_id);
        $getStudent = User::getSingleClass($student_id);
        $data['getStudent'] = $getStudent;
        $data['header_title'] = 'Add Fess Collection';
        $data['PaidAmount'] = StudentAddFessModel::getPaidAmount($student_id, $getStudent->class_id);
        return view('admin.fess_collection.add_collect_fess', $data);
    }


    public function AddCollectFessInsert($student_id, Request $request)
    {
        $getStudent = User::getSingleClass($student_id);
        $PaidAmount = StudentAddFessModel::getPaidAmount($student_id, $getStudent->class_id);
        if (!empty($request->amount)) {
            $RemaningAmount = $getStudent->amount - $PaidAmount;
            if ($RemaningAmount >= $request->amount) {
                $remaning_amount_user = $RemaningAmount - $request->amount;
                $payment = new StudentAddFessModel();
                $payment->student_id = $student_id;
                $payment->class_id = $getStudent->class_id;
                $payment->paid_amount = $request->amount;
                $payment->total_amount = $RemaningAmount;
                $payment->remaning_amount = $remaning_amount_user;
                $payment->payment_type = $request->payment_type;
                $payment->remark = $request->remark;
                $payment->created_by = Auth::id();
                $payment->is_payment = 1;
                $payment->save();

                return redirect()->back()->with('success', 'Fess Add Successfully');
            } else {
                return redirect()->back()->with('error', 'Your Amount Greater than Remaning Amount');
            }
        } else {
            return redirect()->back()->with('error', 'You need add your amount at least 1$');
        }
    }

    public function CollectFessStudent()
    {
        $student_id = Auth::id();
        $data['getFess'] = StudentAddFessModel::getFess($student_id);
        $getStudent = User::getSingleClass($student_id);
        $data['getStudent'] = $getStudent;
        $data['header_title'] = 'Fess Collection';
        $data['PaidAmount'] = StudentAddFessModel::getPaidAmount(Auth::id(), Auth::user()->class_id);
        return view('student.fess_collection', $data);
    }

    public function CollectFessStudentPayment(Request $request)
    {
        $getStudent = User::getSingleClass(Auth::id());
        $PaidAmount = StudentAddFessModel::getPaidAmount(Auth::id(), Auth::user()->class_id);
        if (!empty($request->amount)) {
            $RemaningAmount = $getStudent->amount - $PaidAmount;
            if ($RemaningAmount >= $request->amount) {
                $remaning_amount_user = $RemaningAmount - $request->amount;
                $payment = new StudentAddFessModel();
                $payment->student_id = Auth::id();
                $payment->class_id = Auth::user()->class_id;
                $payment->paid_amount = $request->amount;
                $payment->total_amount = $RemaningAmount;
                $payment->remaning_amount = $remaning_amount_user;
                $payment->payment_type = $request->payment_type;
                $payment->remark = $request->remark;
                $payment->created_by = Auth::id();
                $payment->save();
                $getSetting = SettingModel::getSingle();
                if ($request->payment_type == 'paypal') {
                    $query = [];
                    $query['business']      = $getSetting->paypal_email;
                    $query['cmd']           = '_xclick';
                    $query['item_name']     = "Student Fess";
                    $query['no_shipping']   = '1';
                    $query['item_number']   = $payment->id;
                    $query['amount']        = $request->amount;
                    $query['currency_code'] = 'USD';
                    $query['cancel_return'] = url('student/paypal/payment-error');
                    $query['return']        = url('student/paypal/payment-success');

                    $query_string = http_build_query($query);

                    //header('Location: https://www.paypal.com/cgi-bin/webscr?' . $query_string);
                    header('Location: https://www.sandbox.paypal.com/cgi-bin/webscr?' . $query_string);
                    exit();
                } elseif ($request->payment_type == 'stripe') {
                    $setPublicKey = $getSetting->stripe_key;
                    $setApiKey = $getSetting->stripe_secret;

                    \Stripe\Stripe::setApiKey($setApiKey);

                    $finalprice = $request->amount * 100;

                    $session = \Stripe\Checkout\Session::create([
                        'customer_email' => Auth::user()->email,
                        'payment_method_types' => ['card'],
                        'line_items' => [[
                            'name' => 'Student Fess',
                            'description' => 'Student Fess',
                            'images' => [url('assets/img/logo-2x.png')],
                            'amount' => intval($finalprice),
                            'currency' => 'usd',
                            'quantity' => 1,
                        ]],
                        'success_url' => url('student/stripe/payment-success'),
                        'cancel_url' => url('student/stripe/payment-error'),
                    ]);
                    $payment->stripe_session_id = $session['id'];
                    $payment->save();
                    $data['session_id'] = $session['id'];
                    Session::put('stripe_session_id', $session['id']);
                    $data['setPublicKey'] = $setPublicKey;

                    return view('stripe_charge', $data);
                }
            } else {
                return redirect()->back()->with('error', 'Your Amount Greater than Remaning Amount');
            }
        } else {
            return redirect()->back()->with('error', 'You need add your amount at least 1$');
        }
    }

    public function PaymentError()
    {
        return redirect('student/fees_collection')->with('error', 'Due To Some Error Please Try Again');
    }

    public function PaymentSuccess(Request $request)
    {
        if (!empty($request->item_number) && !empty($request->st) && $request->st == 'Completed') {
            $fess = StudentAddFessModel::getSingle($request->item_number);
            if (!empty($fess)) {
                $fess->is_payment = 1;
                $fess->payment_data = json_encode($request->all());
                $fess->save();

                Session::forget('stripe_session_id');

                return redirect('student/fees_collection')->with('success', 'Your Payment Sucessfully');
            } else {
                return redirect('student/fees_collection')->with('error', 'Due To Some Error Please Try Again');
            }
        } else {
            return redirect('student/fees_collection')->with('error', 'Due To Some Error Please Try Again');
        }
    }

    public function PaymentSuccessStripe(Request $request)
    {
        $getSetting = SettingModel::getSingle();
        $setPublicKey = $getSetting->stripe_key;
        $setApiKey = $getSetting->stripe_secret;
        $trans_id = Session::get('stripe_session_id');
        $getFess = StudentAddFessModel::where('tripe_session_id', '=', $trans_id)->first();
        \Stripe\Stripe::setApiKey($setApiKey);

        $getdata = \Stripe\Checkout\Session::retrieve($trans_id);

        if (!empty($getdata->id) && ($getdata->id == $trans_id) && !empty($getFess) && $getdata->status == 'complete' && $getdata->payment_status == 'paid') {
            $getFess->is_payment = 1;
            $getFess->payment_data = json_encode($getdata);
            $getFess->save();
            return redirect('student/fees_collection')->with('success', 'Your Payment Sucessfully');
        } else {
            return redirect('student/fees_collection')->with('error', 'Due To Some Error Please Try Again');
        }
    }


    public function FessCollectionParent($student_id)
    {

        $data['getFess'] = StudentAddFessModel::getFess($student_id);
        $getStudent = User::getSingleClass($student_id);
        $data['getStudent'] = $getStudent;
        $data['header_title'] = 'Fess Collection';
        $data['PaidAmount'] = StudentAddFessModel::getPaidAmount($student_id, $getStudent->class_id);
        return view('parent.my_fess_collection', $data);
    }



    public function CollectFessStudentPaymentParent($student_id, Request $request)
    {
        $getStudent = User::getSingle($student_id);
        $PaidAmount = StudentAddFessModel::getPaidAmount($student_id, $getStudent->class_id);
        if (!empty($request->amount)) {
            $RemaningAmount = $getStudent->amount - $PaidAmount;
            if ($RemaningAmount >= $request->amount) {
                $remaning_amount_user = $RemaningAmount - $request->amount;
                $payment = new StudentAddFessModel();
                $payment->student_id = $getStudent->id;
                $payment->class_id = $getStudent->class_id;
                $payment->paid_amount = $request->amount;
                $payment->total_amount = $RemaningAmount;
                $payment->remaning_amount = $remaning_amount_user;
                $payment->payment_type = $request->payment_type;
                $payment->remark = $request->remark;
                $payment->created_by = Auth::id();
                $payment->save();
                $getSetting = SettingModel::getSingle();
                if ($request->payment_type == 'paypal') {
                    $query = [];
                    $query['business']      = $getSetting->paypal_email;
                    $query['cmd']           = '_xclick';
                    $query['item_name']     = "Student Fess";
                    $query['no_shipping']   = '1';
                    $query['item_number']   = $payment->id;
                    $query['amount']        = $request->amount;
                    $query['currency_code'] = 'USD';
                    $query['cancel_return'] = url('parent/paypal/payment-error/' . $student_id);
                    $query['return']        = url('parent/paypal/payment-success/' . $student_id);

                    $query_string = http_build_query($query);

                    //header('Location: https://www.paypal.com/cgi-bin/webscr?' . $query_string);
                    header('Location: https://www.sandbox.paypal.com/cgi-bin/webscr?' . $query_string);
                    exit();
                } elseif ($request->payment_type == 'stripe') {
                    $setPublicKey = $getSetting->stripe_key;
                    $setApiKey = $getSetting->stripe_secret;

                    \Stripe\Stripe::setApiKey($setApiKey);

                    $finalprice = $request->amount * 100;

                    $session = \Stripe\Checkout\Session::create([
                        'customer_email' => Auth::user()->email,
                        'payment_method_types' => ['card'],
                        'line_items' => [[
                            'name' => 'Student Fess',
                            'description' => 'Student Fess',
                            'images' => [url('assets/img/logo-2x.png')],
                            'amount' => intval($finalprice),
                            'currency' => 'usd',
                            'quantity' => 1,
                        ]],
                        'success_url' => url('parent/stripe/payment-success'),
                        'cancel_url' => url('parent/stripe/payment-error'),
                    ]);
                    $payment->stripe_session_id = $session['id'];
                    $payment->save();
                    $data['session_id'] = $session['id'];
                    Session::put('stripe_session_id', $session['id']);
                    $data['setPublicKey'] = $setPublicKey;

                    return view('stripe_charge', $data);
                }
            } else {
                return redirect()->back()->with('error', 'Your Amount Greater than Remaning Amount');
            }
        } else {
            return redirect()->back()->with('error', 'You need add your amount at least 1$');
        }
    }

    public function PaymentErrorParent($student_id)
    {
        return redirect('parent/my_student/fess_collection/' . $student_id)->with('error', 'Due To Some Error Please Try Again');
    }

    public function PaymentSuccessParent($student_id, Request $request)
    {
        if (!empty($request->item_number) && !empty($request->st) && $request->st == 'Completed') {
            $fess = StudentAddFessModel::getSingle($request->item_number);
            if (!empty($fess)) {
                $fess->is_payment = 1;
                $fess->payment_data = json_encode($request->all());
                $fess->save();

                Session::forget('stripe_session_id');

                return redirect('parent/my_student/fess_collection/' . $student_id)->with('success', 'Your Payment Sucessfully');
            } else {
                return redirect('parent/my_student/fess_collection/' . $student_id)->with('error', 'Due To Some Error Please Try Again');
            }
        } else {
            return redirect('parent/my_student/fess_collection/' . $student_id)->with('error', 'Due To Some Error Please Try Again');
        }
    }

    public function collect_fess_report(Request $request)
    {
        $data['getRecord'] = StudentAddFessModel::getRecord();
        $data['header_title'] = 'Collect Fess Report';
        return view('admin.fess_collection.collect_fess_report', $data);
    }
}
