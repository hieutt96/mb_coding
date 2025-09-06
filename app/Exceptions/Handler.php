<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Request;
use Log;
use App\Exceptions\AppException;
use Illuminate\Http\Client\ConnectionException;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $exception)
    {
        Log::error(json_encode($exception));
        if($this->isHttpException($exception) && !Request::is('api*')) {
            $statusCode = $exception->getStatusCode();
            switch ($statusCode) {
                case '404':
                case '500':
                    Log::info($request->ip());
                    throw new AppException(AppException::ERR_VALIDATION, __('common.request_invalid'));
            }
        }
        $classException =last(explode('\\', get_class($exception)));
        if(in_array($classException, ['AuthorizationException'])){

            throw new AppException(AppException::ERR_VALIDATION, __('common.request_invalid'));
        }
        if(in_array($classException, ['ValidationException'])) {
            if(Request::is('api*')){
                $keyFirst = array_key_first($exception->validator->getMessageBag()->getMessages());
                $message = $exception->validator->getMessageBag()->getMessages()[$keyFirst][0];
                $json = [
                    'code' => AppException::ERR_VALIDATION,
                    'message' => $message,
                    'count' => 0,
                    'data' => [],
                ];
                return response()->json($json, 200);
            }else {
                return redirect()->back()->withInput()->with('errors', $exception->validator->getMessageBag());
            }
        }
        if(in_array($classException, ['ConnectionException'])){

            $json = [
                'code' => AppException::ERR_REDIS_CONNECTION,
                'message' => "Hệ thống đang gián đoạn. Mong quý khách thông cảm vì sự bất tiện này, vui lòng truy cập lại sau!",
                'count' => 0,
                'data' => [],
            ];
            return response()->json($json, 200);
        }
        if(in_array($classException, ['QueryException'])){

            $json = [
                'code' => AppException::ERR_SYSTEM,
                'message' => "Có lỗi trong quá trình xử lý. Vui lòng liên hệ bộ phận IT để được hỗ trợ",
                'count' => 0,
                'data' => [],
            ];
            return response()->json($json, 200);
        }
        return parent::render($request, $exception);
    }
}
