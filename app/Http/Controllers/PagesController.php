<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Genders;
use App\Models\Options;
use App\Models\User;
use App\Models\Questions;
use Illuminate\Http\Request;
use Illuminate\Contracts\Encryption\DecryptException;

class PagesController extends Controller
{
    public function index(Request $Request)
    {
        return view('landing_page',['background' => 'bg1']);
    }

    public function testPage(Request $request)
    {
        $genders = Genders::all();
        return view('test', ['genders' => $genders,'background' => 'bg2']);
    }

    public function startMainTestPage(Request $request)
    {
        $age = $request['age'];
        $gender = $request['gender'];

        if (empty($age) | empty($gender)) {
            return redirect()->route('test_page');
        } else {
            $category = Category::where('default', '1')->first();

            $question = Questions::where('category_id',$category->id)->first();
            return view('main_test', ['age' => $age, 'gender' => $gender, 'question' => $question,'background' => 'bg10']);
        }
    }

    public function getResult($id)
    {
        $user = User::find($id);
        $options = Options::all();
        $total = 0.00;
        foreach ($options as $option) {
            $total = $total + $option->score;
        }

        echo '<br>';
        $main = 0.00;
        foreach ($user->result as $res) {

            $main = $main + $res->option->score;
        }

        $result = (($main / $total) * 100);
        return (int) $result;
    }

    public function showResult(Request $request, $id)
    {
        try {
            $decrypted = decrypt($id);
            $final = $this->getResult($decrypted);
            return view('result', ['score' => $final,'background' => 'result']);
        } catch (DecryptException $e) {
            return redirect()->route('test_page');
        }
    }
}
