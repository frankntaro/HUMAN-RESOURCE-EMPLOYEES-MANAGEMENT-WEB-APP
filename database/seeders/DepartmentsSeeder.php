<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Company;
class DepartmentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      $companies = Company::all();   
      foreach($companies as $company){
       $departments = $company->departments()->createMany([
        [
            'name'=> 'Engineering',
        ],
        [
            'name'=> 'Human Resource',
        ],
        [   
        'name'=> 'Finance',
        ],
        [
            'name'=> 'Marketing',
        ],

        ]);
      
      foreach($departments as $department){
        switch ($department->name){
          case'Engineering':
            $designations = [
              'Software Engineer',
              'Senior software Engineer',
              'Engineering Manager',
              'Director of Engineering',
            ];
          break;
            case 'Human Resource':
            $designations = [
              'HR Assistant',
              'HR Manager',
              'Recruiter',
              'Director of HR',
            ];
            break;
            case 'Finance':
            $designations = [
              'Accountant',
              'Finance Manager',
              'Financial Analyst',
              'Director of Finance',
            ];
            break;
            case 'Marketing':
            $designations = [
              'Marketing Coordinator',
              'Marketing Manager',
              'Content Strategist',
              'Director of Marketing',
            ];
            break;
          
          default:
          $designations =[];
          break;
        }
        foreach($designations as $designation){
          $department->designations()->create([
            'name'=>$designation,
             'company_id' => $company->id, // ✅ FIXED HERE
          ]);
        }
      } 
      }  //

    }
}
