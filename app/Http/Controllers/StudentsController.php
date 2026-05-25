<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentsController extends Controller
{
    //JJJK: get all students
    public function index()
    {
        return response()
            ->json(Student::all())
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }
     //JJJK: GET student by ID
    public function show($id)
    {   
        $student = Student::find($id);

        if(!$student){
            return response()
            ->json(['message'=> 'JJJK: Student not found'], 404)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
        }
        return response()
            ->json($student)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }

    //JJJK: POST add new student
    public function store (Request $request)
    {
        $validated = $request -> validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:students,email',
            'course' => 'required|string',
        ]);

        $student = Student::create($validated);

        return response()
            ->json($student)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }


    //JJJK: PUT full update
    public function update(Request $request,$id)
    {
        $student = Student::find($id);
        
        if(!$student){
            return response()
                ->json(['message'=> 'JJJK: Student not found'], 404)
                ->setEncodingOptions(JSON_PRETTY_PRINT);
        }

        $validated = $request -> validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:students,email,'.$id,
            'course' => 'required|string',
        ]);

        $student->update($validated);

        return response()
            ->json($student)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }

    //JJJK: PATCH partial update
    public function patch(Request $request,$id)
    {
         $student = Student::find($id);
        
        if(!$student){
            return response()
               ->json(['message'=> 'JJJK: Student not found'], 404)
                ->setEncodingOptions(JSON_PRETTY_PRINT);
        }
        $validated = $request -> validate([
            'name' => 'sometimes|string',
            'email' => 'sometimes|email|unique:students,email,' . $id,
            'course' => 'sometimes|string',
        ]);

        $student->update($validated);

        return response()
            ->json($student)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }
    //JJJK: DELETE student by ID
    public function destroy($id)
    {
        $student = Student::find($id);
         if(!$student){
            return response()
               ->json(['message'=> 'JJJK: Student not found'], 404)
                ->setEncodingOptions(JSON_PRETTY_PRINT);
        }
        $student->delete();

        return response()
            ->json($student)
            ->setEncodingOptions(JSON_PRETTY_PRINT);
    }
    //JJJK: DELETE all students
    public function destroyAll()
    {
       Student::truncate();

        return response()->json([
                'message'=> 'JJJK: All students deleted successfully!'
            ]);
               
    }
}