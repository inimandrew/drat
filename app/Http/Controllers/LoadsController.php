<?php

namespace App\Http\Controllers;

use Validator;
use Str;
use App\Models\User;
use App\Models\Results;
use App\Models\QuestionSequences;
use Illuminate\Http\Request;

class LoadsController extends Controller
{
    public function getQuestions(Request $request, $prev_question, $option)
    {
        $data = [
            'question_id' => $prev_question,
            'option_id' => $option
        ];
        $rules = [
            'question_id' => ['required', 'exists:questions,id'],
            'option_id' => ['required', 'exists:options,id'],
        ];

        $validator = Validator::make($data, $rules);
        if ($validator->fails()) {
            return response()->json(['message' => 'Invalid Question or Option']);
        } else {
            $sequence = QuestionSequences::where('previous_question_id', $data['question_id'])->where('option_id', $data['option_id'])->first();
            if(!empty($sequence)){
                $resultArray = $this->returnQuestionData($sequence->next_question);
                return response()->json([$resultArray]);
            }else{
                return response()->json(['message' => 'Final Question']);
            }

        }
    }

    public function returnQuestionData($question)
    {
        $returnArray = [];
        $optionsArray = [];
        $returnArray['question'] = [
            'id' => $question->id,
            'question' => $question->question,
            'type' => $question->question_type_id,
        ];
        foreach ($question->option as $option) {
            $options = [
                'id' => $option->id,
                'option' => $option->option,
            ];
            if ($option->message()->count()) {
                $options['message'] = $option->message->message;
            }
            array_push($optionsArray, $options);
        }

        $returnArray['options'] = $optionsArray;

        return $returnArray;
    }

    public function submitResponses(Request $request){
        $data = $request->except('_token');
        foreach($data['response'] as $index => $value){
            if(empty($value)){
                unset($data['response'][$index]);
            }
        }
        if(!empty($data['checkbox_response'])){
            foreach($data['checkbox_response'] as $index => $value){
                if(empty($value)){
                    unset($data['checkbox_response'][$index]);
                }
            }
        }



        $random = Str::random(10);
        $user = User::create([
            'name' => 'Anonymous'.$random,
            'age' => $data['age'],
            'gender_id' => $data['gender'],
            'ip_address' => $request->ip()
        ]);
            if($user){
                foreach($data['response'] as $index => $value){
                    $user->result()->create([
                        'question_id' => $index,
                        'option_id' => $value
                    ]);
                }

                if(!empty($data['checkbox_response'])){
                    foreach($data['checkbox_response'] as $i => $val){
                            if(!empty($val)){
                                foreach($val as $res){

                                        $user->result()->create([
                                            'question_id' => $i,
                                            'option_id' => $res
                                        ]);

                                }

                            }

                    }
                }


                return response()->json(['message' => 'Response Submitted Successfully','user_id' => \encrypt($user->id)]);
            }

    }
}
