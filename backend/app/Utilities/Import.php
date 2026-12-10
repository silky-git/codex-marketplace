<?php

namespace App\Utilities;

use Throwable;
use App\Jobs\Auth\NotifyUser;
use Illuminate\Support\Facades\DB;
use App\Notifications\Common\ImportCompleted;
use Maatwebsite\Excel\Validators\ValidationException;

class Import
{
    /**
     * Import the excel file or catch errors
     *
     * @param $class
     * @param $request
     * @param $translation
     *
     * @return array
     */
    public static function fromExcel($class, $request, $translation)
    {
        DB::beginTransaction();

        try {
            $file = $request->file('import');

            if (should_queue()) {
                $rows = $class->toArray($file);

                $total_rows = 0;
                if (!empty($rows[0])) {
                    $total_rows = count($rows[0]);
                } else if (!empty($sheets = $class->sheets())) {
                    $total_rows = count($rows[array_keys($sheets)[0]]);
                }

                $class->queue($file)->onQueue('imports')->chain([
                    new NotifyUser(user(), new ImportCompleted($translation, $total_rows)),
                ]);

                $message = trans('messages.success.import_queued', ['type' => $translation]);
            } else {
                $class->import($file);

                $message = trans('messages.success.imported', ['type' => $translation]);
            }

            $response = [
                'success'   => true,
                'error'     => false,
                'data'      => null,
                'message'   => $message,
            ];

            DB::commit();
        } catch (Throwable $e) {
            DB::rollBack();
            if ($e instanceof ValidationException) {

                foreach ($e->failures() as $failure) {
                    $message = trans('messages.error.import_column', [
                        'message'   => collect($failure->errors())->first(),
                        'column'    => $failure->attribute(),
                        'line'      => $failure->row(),
                    ]);



                    flash($message)->error()->important();
                }

                $message = '';
            } else {
                $message = $e->getMessage();
            }

            // info($e->getMessage()." ------------ ".$e->getLine()."---------".$e->getFile());

            $response = [
                'success'   => false,
                'error'     => true,
                'data'      => null,
                'message'   => "Import failed recheck your file and try again.",
                // "message"  => $e->getMessage()."-----".$e->getFile()."-----".$e->getLine()
            ];

            \Log::error("DEBUG: Import failed Start gere");
            \Log::error($e->getMessage()." ------------ ".$e->getLine()."---------".$e->getFile());
        }

        return $response;
    }
}
