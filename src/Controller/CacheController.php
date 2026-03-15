<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;
use Symfony\Component\HttpKernel\KernelInterface;

class CacheController extends AbstractController
{
    private $projectDir;
    private $cacheClearPassword;

    public function __construct(KernelInterface $kernel, string $cacheClearPassword)
    {
        $this->projectDir = $kernel->getProjectDir();
        $this->cacheClearPassword = $cacheClearPassword;
    }

    #[Route('/clear-cache', name: 'clear_cache')]
    public function clearCache(Request $request): Response
    {
        $password = $request->request->get('password');
        $message = '';

        if ($password === $this->cacheClearPassword) {
            try {
                
                $processClear = new Process(['php', 'bin/console', 'cache:clear', '--no-warmup'], $this->projectDir);
                $processClear->mustRun();
                
                $processWarmup = new Process(['php', 'bin/console', 'cache:warmup'], $this->projectDir);
                $processWarmup->mustRun();

                $message = '<p>Cache cleared and warmed up successfully.</p>';
            } catch (ProcessFailedException $exception) {
                $message = '<p>Failed to clear cache: ' . $exception->getMessage() . '</p>';
            }
        } else if ($request->isMethod('POST')) {
            $message = '<p>Incorrect password, please try again.</p>';
        }

        return new Response(
            <<<HTML
            <html>
            <body>
                {$message}
                <form method="post">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password">
                    <button type="submit">Clear Cache</button>
                </form>
            </body>
            </html>
            HTML
        );
    }
}