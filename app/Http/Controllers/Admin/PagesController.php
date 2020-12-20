<?php

namespace App\Http\Controllers\Admin;
use App\Models\QuestionTypes;
use Auth;
use App\Models\Questions;
use App\Models\User;
use App\Models\Options;
use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function login(Request $request){
        if(Auth::check()){
            return redirect()->route('admin_home');
        }else{
            return view('admin.login');
        }

    }

    public function home(Request $request){
        $data['total_users'] = User::count();
        $data['total_categories'] = Category::count();
        $data['total_questions'] = Questions::count();
        return view('admin.restricted.home',['title' => 'Home','data' => $data]);
    }

    public function addCategory(Request $request){
        $categories = Category::all();
        return view('admin.restricted.category',['title' => 'Categories','categories' => $categories]);
    }

    public function addQuestion(Request $request){
        $question_types = QuestionTypes::all();
        $categories = Category::all();
        return view('admin.restricted.add_question',['title' => 'Add New Question','question_types' => $question_types,'categories' => $categories]);
    }

    public function viewQuestions(Request $request,$category_id){
        $questions = Questions::where('category_id',$category_id)->paginate(10);
        return view('admin.restricted.questions',['title' => 'View Questions','questions' => $questions]);
    }

    public function popupMessage(Request $request,$option_id){
        $option = Options::find($option_id);
        if($option){
            return view('admin.restricted.popup',['title' => 'Pop-up Message','option' => $option]);
        }else{
            return redirect()->back()->withErrors(['message' => 'Invalid Option Selected']);
        }
    }

    public function sequence(Request $request,$category_id){
        $questions = Questions::where('category_id',$category_id)->whereHas('option',function($query){
            $query->doesntHave('sequence');
        })->get();
        return view('admin.restricted.sequence',['title' => 'Manage Question Sequence','questions' => $questions]);
    }

    public function getResults(Request $request){
        $users = User::paginate(10);
        return view('admin.restricted.results',['title' => 'Results','users' => $users]);
    }
}
