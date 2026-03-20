<?php

namespace App\Jobs;

use App\Services\ExportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ExportReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 600; // 10 minutes
    public $tries = 3;

    protected $query;
    protected $format;
    protected $filename;
    protected $headers;
    protected $metadata;
    protected $userEmail;
    protected $reportName;

    /**
     * Create a new job instance.
     */
    public function __construct($query, string $format, string $filename, array $headers, array $metadata, string $userEmail, string $reportName)
    {
        $this->query = $query;
        $this->format = $format;
        $this->filename = $filename;
        $this->headers = $headers;
        $this->metadata = $metadata;
        $this->userEmail = $userEmail;
        $this->reportName = $reportName;
    }

    /**
     * Execute the job.
     */
    public function handle(ExportService $exportService): void
    {
        try {
            Log::info("Starting export job for {$this->reportName}", [
                'filename' => $this->filename,
                'format' => $this->format,
                'user_email' => $this->userEmail,
            ]);

            // Generate the export using chunked processing
            $path = $exportService->exportLargeDataset(
                $this->query,
                $this->format,
                $this->filename,
                $this->headers,
                $this->metadata
            );

            Log::info("Export completed successfully", [
                'filename' => $this->filename,
                'path' => $path,
            ]);

            // Send email notification with download link
            $this->sendCompletionEmail($path);

        } catch (\Exception $e) {
            Log::error("Export job failed for {$this->reportName}", [
                'filename' => $this->filename,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Send failure notification
            $this->sendFailureEmail($e->getMessage());

            throw $e;
        }
    }

    /**
     * Send completion email with download link
     */
    protected function sendCompletionEmail(string $path): void
    {
        try {
            $downloadUrl = url('storage/' . $path);
            $expiresAt = now()->addHours(config('reports.export_retention_hours', 24));

            // For now, just log the completion
            // In production, you would send an actual email
            Log::info("Export ready for download", [
                'user_email' => $this->userEmail,
                'download_url' => $downloadUrl,
                'expires_at' => $expiresAt,
            ]);

            // TODO: Implement email notification
            // Mail::to($this->userEmail)->send(new ExportReadyMail($downloadUrl, $this->reportName, $expiresAt));

        } catch (\Exception $e) {
            Log::error("Failed to send completion email", [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Send failure notification email
     */
    protected function sendFailureEmail(string $error): void
    {
        try {
            Log::info("Export failed notification", [
                'user_email' => $this->userEmail,
                'report_name' => $this->reportName,
                'error' => $error,
            ]);

            // TODO: Implement email notification
            // Mail::to($this->userEmail)->send(new ExportFailedMail($this->reportName, $error));

        } catch (\Exception $e) {
            Log::error("Failed to send failure email", [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Export job failed permanently", [
            'filename' => $this->filename,
            'report_name' => $this->reportName,
            'error' => $exception->getMessage(),
        ]);

        $this->sendFailureEmail($exception->getMessage());
    }
}
