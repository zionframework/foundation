<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title><?= $short_class; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet"/>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #f9f9f9;
            color: #343434;
            font-size: 14px;
            margin: 0;
        }

        pre {
            font: 13px/1.5 Consolas, Monaco, Menlo, "Ubuntu Mono", "Liberation Mono", monospace;
        }

        .icon {
            vertical-align: middle;
        }

        .container {
            margin: 0 auto;
            max-width: 1024px;
            padding: 0 15px;
        }

        .header {
            display: flex;
            height: 32px;
            justify-content: space-between;
            margin: 34px 0;

            .header-logo {
                align-items: center;
                display: flex;
                font-size: 32px;
                gap: 10px;
                height: 32px;
                justify-content: space-between;

                .icon {
                    fill: #f53003;
                    height: 32px;
                    vertical-align: bottom;
                    width: 32px;
                }

                .header-title {
                    .header-status {
                        color: #777;
                        font-size: 22px;
                    }
                }
            }
        }

        .exception {
            background-color: #fff;
            display: flex;
            flex-direction: column;
            gap: 20px;
            padding: 20px;

            .exception-container {
                background-color: #fff8f6;
                color: #f53003;
                display: flex;
                flex-direction: column;
                gap: 5px;
                padding: 20px;

                .exception-class {
                    font-size: 18px;
                    font-weight: 500;
                    margin: 0;
                }

                .exception-message {
                    font-size: 14px;
                }
            }

            .exception-trace {
                background-color: #fafafa;
                transition: opacity .2s ease-in-out;

                .exception-trace-header {
                    align-items: center;
                    background-color: #e6e6e6;
                    color: #222;
                    display: flex;
                    font-size: 16px;
                    font-weight: 500;
                    height: 40px;
                    justify-content: space-between;
                    padding: 0 20px;
                    text-decoration: none;
                    transition: background-color .2s ease-in-out;
                    user-select: none;
                    -moz-user-select: none;
                    -webkit-user-select: none;

                    .icon {
                        fill: rgba(0, 0, 0, .2);
                        height: 22px;
                        transition: fill .2s ease-in-out;

                        &.icon-square-plus {
                            display: none;
                        }

                        &.icon-square-minus {
                            display: inline;
                        }
                    }

                    &:hover {
                        background-color: #e1e1e1;

                        .icon {
                            fill: rgba(0, 0, 0, .4);
                        }
                    }
                }

                .exception-trace-lines {
                    display: flex;
                    flex-direction: column;
                    padding: 15px 0;

                    .exception-trace-line {
                        display: flex;
                        flex-direction: row;
                        gap: 20px;
                        padding: 5px 20px;

                        .exception-trace-number {
                            font-weight: 500;
                        }

                        .exception__trace-code {
                            margin: 0;
                        }

                        &.error {
                            background-color: #f8f5e4;
                        }
                    }
                }

                &.hidden {
                    opacity: .5;

                    .exception-trace-header {
                        .icon {
                            &.icon-square-plus {
                                display: inline;
                            }

                            &.icon-square-minus {
                                display: none;
                            }
                        }
                    }

                    .exception-trace-lines {
                        display: none;
                    }
                }
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="header-logo">
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="880" height="880" viewBox="0 0 880 880">
                    <path d="M22.107,0H857.425V1h3V2l4,1,1,2h2l5,6,2,1c8.153,11.552,5,38.836,5,57.975V237.9c-2.921,9.06-12.91,19.09-21.982,21.99H63.074c-17.718,0-40.463,2.428-50.958-5l-5-6-2-1v-2l-2-1-1-4h-1v-3h-1V34.985c0-5.2-.622-12.268,1-15.993h1l1-4,2-1v-2l6-5,1-2h2l1-2h2V2l5-1V0ZM166.989,309.868H721.536c8.529,0,25.726-1.8,31.974,1v1h2l1,2h2v1l3,2v2l2,1a26.605,26.605,0,0,1,3,10h-1v4h-1v2h-1v2l-2,1-2,6-2,1v2h-1v2l-2,1-2,6-2,1-2,6-2,1-2,6-2,1q-0.5,2-1,4l-2,1-2,6-2,1-2,6-2,1q-1,3-2,6l-2,1-1,4-2,1-2,6-2,1v2h-1v2h-1v2l-2,1-2,6-2,1-1,4-2,1-2,6-2,1-2,6-2,1-2,6-2,1v2h-1v2l-2,1-2,6-2,1v2h-1v2h-1v2l-2,1-2,6-2,1q-0.5,2-1,4l-2,1-2,6-2,1-2,6-2,1-2,6-2,1-1,4-2,1q-1,3-2,6l-2,1-2,6-2,1-2,6-2,1-1,4-2,1-2,6-2,1q-1,3-2,6l-2,1v2l-3,2v2l-2,1-5,6h-2l-3,4c-9.888,6.658-21.516,6-37.969,6H29.1a23.427,23.427,0,0,1-15.987-19.991h1v-4h1v-2h1v-2l2-1,2-6,2-1v-2h1v-2l2-1,2-6,2-1,2-6,2-1,2-6,2-1,1-4,2-1v-2h1v-2h1v-2l2-1,2-6c23.915-37.99,44.993-79,68.944-116.95l2-6,2-1,2-6,2-1,2-6,2-1,1-4,2-1,2-6,2-1,2-6,2-1v-2l3-2v-2l2-1,5-6h2l3-4,4-1,1-2h3v-1h2v-1h4v-1ZM22.107,619.736H857.425v1h3v1l4,1,1,2h2l5,6,2,1c8.153,11.552,5,38.836,5,57.975V857.635c-2.921,9.06-12.91,19.09-21.982,21.99H63.074c-17.718,0-40.463,2.428-50.958-5l-5-6-2-1v-2l-2-1-1-4h-1v-3h-1V654.721c0-5.2-.622-12.268,1-15.993h1l1-4,2-1v-2l6-5,1-2h2l1-2h2v-1l5-1v-1Z"/>
                </svg>
                <div class="header-title">
                    Zion Exception
                    <?php if ($exception instanceof Zion\Http\Exception\HttpException): ?>
                        <span class="header-status">
                            <?= $exception->getStatusCode(); ?> <small><?= $exception->getStatusText(); ?></small>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </header>
        <main class="exception">
            <div class="exception-container">
                <h1 class="exception-class"><?= $class; ?></h1>
                <div class="exception-message"><?= $exception->getMessage(); ?></div>
            </div>
            <?php foreach ($trace as $i => $context): ?>
                <?php if (isset($context['file'])): ?>
                    <div class="exception-trace<?= ($i > 0 ? ' hidden' : ''); ?>">
                        <?php if ($i > 0): ?>
                            <a href="javascript:void(0);" class="exception-trace-header" data-trace="<?= $i; ?>">
                                <?= $context['file']; ?>
                                <svg class="icon icon-square-plus" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                                    <!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                                    <path d="M160 96C124.7 96 96 124.7 96 160L96 480C96 515.3 124.7 544 160 544L480 544C515.3 544 544 515.3 544 480L544 160C544 124.7 515.3 96 480 96L160 96zM296 408L296 344L232 344C218.7 344 208 333.3 208 320C208 306.7 218.7 296 232 296L296 296L296 232C296 218.7 306.7 208 320 208C333.3 208 344 218.7 344 232L344 296L408 296C421.3 296 432 306.7 432 320C432 333.3 421.3 344 408 344L344 344L344 408C344 421.3 333.3 432 320 432C306.7 432 296 421.3 296 408z"></path>
                                </svg>
                                <svg class="icon icon-square-minus" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                                    <!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                                    <path d="M160 96C124.7 96 96 124.7 96 160L96 480C96 515.3 124.7 544 160 544L480 544C515.3 544 544 515.3 544 480L544 160C544 124.7 515.3 96 480 96L160 96zM232 296L408 296C421.3 296 432 306.7 432 320C432 333.3 421.3 344 408 344L232 344C218.7 344 208 333.3 208 320C208 306.7 218.7 296 232 296z"></path>
                                </svg>
                            </a>
                        <?php else: ?>
                            <div class="exception-trace-header"><?= $context['file']; ?></div>
                        <?php endif; ?>
                        <div class="exception-trace-lines">
                            <?php foreach ($context['lines'] ?? [] as $j => $line): ?>
                                <div class="exception-trace-line<?= ($j === $context['line'] ? ' error' : ''); ?>">
                                    <div class="exception-trace-number"><?= $j; ?></div>
                                    <pre class="exception__trace-code"><?= $line; ?></pre>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </main>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const headers = document.querySelectorAll('[data-trace]');
            headers.forEach(header => {
                header.addEventListener('click', event => {
                    event.preventDefault();

                    const trace = header.closest('.exception-trace');
                    if (trace !== null) {
                        trace.classList.toggle('hidden');
                    }
                })
            })
        });
    </script>
</body>
</html>