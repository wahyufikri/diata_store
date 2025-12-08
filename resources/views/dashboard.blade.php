@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Document</title>
    </head>

    <body>
        <h1>INI DASHBOARD</h1>

        {{-- TABLE --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">Responsive Table</div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Table heading</th>
                                <th>Table heading</th>
                                <th>Table heading</th>
                                <th>Table heading</th>
                                <th>Table heading</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">1</th>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>
                                    <button type="button" class="btn btn-info btn-icon btn-icon-sm">
                                        <i class="fa fa-search"></i>
                                    </button>

                                    <button type="button" class="btn btn-warning btn-icon btn-icon-sm">
                                        <i class="fa fa-pen"></i>
                                    </button>

                                    <button type="button" class="btn btn-danger btn-icon btn-icon-sm">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">2</th>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                            </tr>
                            <tr>
                                <th scope="row">3</th>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                                <td>Table cell</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- BUTTON --}}
        <button type="button" class="btn btn-primary"> + Tambah Data</button>
        <button type="button" class="btn btn-primary"> Submit </button>
        <button type="button" class="btn btn-danger">Delete</button>

        <br>
        <br>
        <br>



    </body>

    </html>
@endsection
