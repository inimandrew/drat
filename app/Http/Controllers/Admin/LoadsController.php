<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\PagesController;
use App\Models\Questions;
use App\Models\Options;
use App\Models\Category;
use App\Models\User;
use App\Models\QuestionSequences;
use Session;
use Auth;
use Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoadsController extends Controller
{
    private $result_function;

    public function __construct(PagesController $result_function)
    {
        $this->result_function = $result_function;
    }
    public function authenticate(Request $request)
    {
        $data = $request->except('_token');
        $rules = [
            'email' => ['required', 'email', 'exists:admins'],
            'password' => ['required', 'alpha_dash', 'min:8', 'max:20'],
        ];
        $messages = [
            'email.exists' => 'This Email is Invalid'
        ];
        $validation = Validator::make($data, $rules, $messages);
        if ($validation->fails()) {
            Session::put('red', 1);
            return redirect()->back()->withErrors($validation->errors())->withInput();
        } else {
            if (Auth::guard('admin')->attempt(['email' => $data['email'], 'password' => $data['password']], 1)) {
                return redirect()->route('admin_home');
            } else {
                Session::put('red', 1);
                return redirect()->back()->withErrors(['password' => 'Wrong Password'])->withInput();
            }
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        Session::put('blue', 1);
        return redirect()->route('admin_logout')->withErrors(['message' => 'Logged out Successfully']);
    }

    public function addCategory(Request $request)
    {
        $data = $request->except('_token');
        $rules = [
            'name' => ['required', 'string', 'unique:categories'],
        ];

        $validation = Validator::make($data, $rules);
        if ($validation->fails()) {
            Session::put('red', 1);
            return redirect()->back()->withErrors($validation->errors())->withInput();
        } else {
            $data['name'] = strtoupper($data['name']);
            $category = Category::create($data);
            if ($category) {
                Session::put('green', 1);
                return redirect()->back()->withErrors(['message' => 'Category Created Successfully']);
            }
        }
    }

    public function activate(Request $request,$category_id,$status){
        $category = Category::find($category_id);
            if($category){
                    if($category->default = '1'){
                        Session::put('blue', 1);
                        return redirect()->back()->withErrors(['message' => 'You cannot disable the default category']);
                    }else{
                        $category->active = $status;
                        $category->save();
                            if($status == '0'){
                                $message = $category->name.' has been disabled';
                            }else{
                                $message = $category->name.' has been active';
                            }
                        Session::put('green', 1);
                        return redirect()->back()->withErrors(['message' => $message]);
                    }

            }
    }

    public function makeDefault(Request $request,$category_id){
        $data = [
            'id' => $category_id
        ];
        $rules = [
            'id' => ['required','exists:categories']
        ];

        $messages = [
            'id.required' => 'Invalid Category',
            'id.exists' => 'Invalid Category'
        ];

        $validation = Validator::make($data, $rules,$messages);
        if ($validation->fails()) {
            Session::put('red', 1);
            return redirect()->back()->withErrors($validation->errors());
        } else {
            $category = Category::where('default','1')->update(['default'=>'0']);
            $make_default = Category::find($data['id']);
            $make_default->default = '1';
            $success_make_default = $make_default->save();

                Session::put('green', 1);
                return redirect()->back()->withErrors(['message' => $make_default->name.' Category Created Successfully']);
        }
    }

    public function addQuestion(Request $request)
    {
        $data = $request->except('_token');
        $rules = [
            'category_id' => ['required', 'exists:categories,id'],
            'question_type_id' => ['required', 'numeric'],
            'question' => ['required', 'string'],
            'options.*' => ['required', 'string'],
            'scores.*' => ['nullable', 'numeric']
        ];

        $validation = Validator::make($data, $rules);
        if ($validation->fails()) {
            Session::put('red', 1);
            return redirect()->back()->withErrors($validation->errors())->withInput();
        } else {

            $question = Questions::create([
                'category_id' => $data['category_id'],
                'question' => $data['question'],
                'question_type_id' => $data['question_type_id']
            ]);

            $i = 0;

            if ($question) {
                foreach ($data['options'] as $option) {
                    $option_success = $question->option()->create([
                        'option' => $option,
                        'score' => empty($data['scores'][$i]) ? '0' : $data['scores'][$i]
                    ]);
                    $i = $i + 1;
                }
            }
            Session::put('green', 1);
            return redirect()->back()->withErrors(['message' => 'Question added successfully']);
        }
    }

    public function popupMessage(Request $request)
    {
        $data = $request->except('_token');
        $rules = [
            'option_id' => ['required', 'exists:options,id']
        ];
        $messages = [
            'option_id.required' => 'Option selected is Invalid',
            'option_id.exists' => 'Option selected is Invalid'
        ];

        $validation = Validator::make($data, $rules, $messages);
        if ($validation->fails()) {
            Session::put('red', 1);
            return redirect()->back()->withErrors($validation->errors());
        } else {
            $option = Options::find($data['option_id']);
            if ($option->message()->count() == 0) {
                $option->message()->create([
                    'message' => $data['message']
                ]);
            } else {
                $option->message()->update([
                    'message' => $data['message']
                ]);
            }

            Session::put('green', 1);
            return redirect()->route('view_questions_page',[$option->question->category_id])->withErrors(['message' => 'Popup Message added successfully']);
        }
    }

    public function getOptions(Request $request, $question_id)
    {
        $question = Questions::find($question_id);

        if ($question) {
            $options = $question->option;
            $options_array = [];
            foreach ($options as $option) {
                $options_array[$option->id] = $option->option;
            }
            return response()->json($options_array);
        } else {
            return response()->json(['error' => 'Invalid Question']);
        }
    }

    public function addSequence(Request $request)
    {
        $data = $request->except('_token');
        $rules = [
            'option_id' => ['required', 'exists:options,id'],
            'question_id' => ['required', 'exists:questions,id'],
            'next_question_id' => ['required', 'exists:questions,id']
        ];
        $validation = Validator::make($data, $rules);
        if ($validation->fails()) {
            Session::put('red', 1);
            return redirect()->back()->withErrors($validation->errors());
        } else {
            if ($data['question_id'] == $data['next_question_id']) {
                Session::put('red', 1);
                return redirect()->back()->withErrors(['message' => 'The previous question cannot be the next question also']);
            } else {
                $check_entry = QuestionSequences::where('previous_question_id', $data['question_id'])->where('option_id', $data['option_id'])->count();
                if ($check_entry > 0) {
                    Session::put('red', 1);
                    return redirect()->back()->withErrors(['message' => 'The selected previous question and option already has a registered sequence']);
                } else {
                    $check_entry2 = QuestionSequences::where('previous_question_id', $data['question_id'])->where('option_id', $data['option_id'])->where('next_question_id', $data['next_question_id'])->count();
                    if ($check_entry2 > 0) {
                        Session::put('red', 1);
                        return redirect()->back()->withErrors(['message' => 'The selected previous question and option and next question already has a registered sequence']);
                    }
                    QuestionSequences::create([
                        'previous_question_id' => $data['question_id'],
                        'option_id' => $data['option_id'],
                        'next_question_id' => $data['next_question_id']
                    ]);
                    Session::put('green', 1);
                    return redirect()->back()->withErrors(['message' => 'Sequence successfully registered']);
                }
            }
        }
    }

    public function deleteQuestion(Request $request,$question_id){
        $question = Questions::find($question_id);

            if(($question->sequence->count() == 0) && ($question->next_question->count() == 0)){
                $question->delete();
                Session::put('green',1);
                return redirect()->back()->withErrors(['message' => 'Question Deleted Successfully']);
            }else{
                Session::put('blue',1);
                return redirect()->back()->withErrors(['message' => 'You cannot delete a question that has been added to the sequence']);
            }

    }

    public function retrieveResponses(Request $request,$user_id){
        $user = User::find($user_id);
        $total = Options::where('score','!=',0.00)->sum('score');
        $sum = 0;
        $returnArray = [];

            foreach($user->result()->orderBy('question_id')->get() as $res){
                $sum = $sum + $res->option->score;

                        array_push($returnArray,[
                            'question_type' => $res->option->question->question_type_id,
                            'question' => $res->option->question->question,
                            'response' => $res->option->option
                        ]);
            }
            $score = (int) (($sum/$total) * 100);

            return response()->json(['responses'=>$returnArray,'score'=>$score]);
    }
}
