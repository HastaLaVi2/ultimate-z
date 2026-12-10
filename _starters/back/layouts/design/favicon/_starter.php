<?php

/**
 * Copyright since 2021 the ultimate z and Contributors
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/OSL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@theultimatez.com so we can send you a copy immediately.
 *
 */
class zPageStarter extends zPage {
    public function __construct($id_page = NULL, $id_lang = NULL) {
        parent::__construct($id_page, $id_lang);
    }

    public function _zStarter(array $data = NULL, $zSmarty = NULL) {
        $z = $zSmarty->tpl_vars["z"]->value;
        $zContent = $zSmarty->tpl_vars["zContent"]->value;
        $zUser = $zSmarty->tpl_vars["zUser"]->value;
        $zThis = $zSmarty->tpl_vars["zThis"]->value;

        if ($zUser->id_rank !== "1" && $zUser->id_rank !== "2") {
            header("Location: " . $zContent->srcFull["_main"] . "index.php?view=403");
        }

        if (!empty($data)) {
            $result = array();

            $data["iosType"] = $data["iosType"] == "differ" ? "background_and_margin" : "no_change";
            $data["winType"] = $data["winType"] == "white" ? "white_silhouette" : "no_change";
            $data["androidType"] = $data["androidType"] == "differ" ? "background_and_margin" : ($data["androidType"] == "shadow" ? "shadow" : "no_change");

            $jsonData = '{
                "favicon_generation": {
                    "api_key": "' . (defined("FAVICON_API_KEY") ? FAVICON_API_KEY : "") . '",
                    "master_picture": {
                        "type": "url",
                        "url": "https://onucyirmibir.com/_favicon/favicon.png"
                    },
                    "files_location": {
                        "type": "path",
                        "path": "/_favicon"
                    },
                    "favicon_design": {
                        "desktop_browser": {},
                        "ios": {
                            "picture_aspect": "' . $data["iosType"] . '",
                            "margin": "' . ((100 - intval($data["iosDiffer_size"])) / 2) . '%",
                            "background_color": "' . $data["iosDiffer_bg"] . '",
                            "app_name": "' . $z->name . '",
                            "startup_image": {
                                "master_picture": {
                                    "type": "url",
                                    "url": "https://onucyirmibir.com/_favicon/favicon.png"
                                },
                                "background_color": "' . $data["iosDiffer_bg"] . '"
                            },
                            "assets": {
                                "ios6_and_prior_icons": true,
                                "ios7_and_later_icons": true,
                                "precomposed_icons": true,
                                "declare_only_default_icon": true
                            }
                        },
                        "windows": {
                            "picture_aspect": "' . $data["winType"] . '",
                            "background_color": "' . $data["winDiffer_bg"] . '",
                            "assets": {
                                "windows_80_ie_10_tile": true,
                                "windows_10_ie_11_edge_tiles": {
                                    "small": true,
                                    "medium": true,
                                    "big": true,
                                    "rectangle": true
                                }
                            },
                            "existing_manifest": "{\"name\": \"' . $z->name . '\"}",
                            "app_name": "' . $z->name . '"
                        },
                        "firefox_app": {
                            "picture_aspect": "circle",
                            "keep_picture_in_circle": "true",
                            "circle_inner_margin": "5",
                            "background_color": "' . $data["winDiffer_bg"] . '",
                            "manifest": {
                                "app_name": "' . $z->name . '",
                                "app_description": "' . $z->name . '",
                                "developer_name": "13/21",
                                "developer_url": "https://onucyirmibir.com"
                            }
                        },
                        "android_chrome": {
                            "picture_aspect": "' . $data["androidType"] . '",
                            "manifest": {
                                "name": "' . $z->name . '",
                                "display": "standalone",
                                "orientation": "portrait",
                                "start_url": "",
                                "existing_manifest": "{\"name\": \"' . $z->name . '\"}",
                                "theme_color": "' . $data["androidDiffer_bg"] . '"
                            },
                            "assets": {
                                "legacy_icon": true,
                                "low_resolution_icons": false
                            },
                            "theme_color": "' . $data["androidDiffer_bg"] . '",
                            "app_name": "' . $z->name . '"
                        },
                        "safari_pinned_tab": {
                            "picture_aspect": "black_and_white",
                            "threshold": 60,
                            "theme_color": "' . $data["macDiffer_bg"] . '"
                        },
                        "coast": {
                            "picture_aspect": "background_and_margin",
                            "background_color": "#ffffff",
                            "margin": "12%"
                        },
                        "open_graph": {
                            "picture_aspect": "background_and_margin",
                            "background_color": "#ffffff",
                            "margin": "12%",
                            "ratio": "1.91:1"
                        },
                        "yandex_browser": {
                            "background_color": "#ffffff",
                            "manifest": {
                                "show_title": true,
                                "version": "1.0"
                            }
                        }
                    },
                    "settings": {
                        "compression": "3",
                        "scaling_algorithm": "Mitchell",
                        "error_on_image_too_small": true,
                        "readme_file": false,
                        "html_code_file": false,
                        "use_path_as_is": false
                    },
                    "versioning": false
                }
            }';
        
            $apiUrl = "https://realfavicongenerator.net/api/favicon";
        
            $curl = curl_init($apiUrl);
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($curl, CURLOPT_POSTFIELDS, $jsonData);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_HTTPHEADER, array(
                "Content-Type: application/json",
                "Content-Length: " . strlen($jsonData)
            ));
        
            $response = curl_exec($curl);
        
            if ($response === false) {
                $result["type"] = "error";
                $result["message"] = "cURL error: " . curl_error($curl);
            } else {
                $responseData = json_decode($response, true);

                $package = $responseData["favicon_generation_result"]["favicon"]["package_url"];
                file_put_contents($zContent->src["main"]."/_favicon/package.zip", fopen($package, "r"));

                ob_clean();
                $zip = new ZipArchive();
                $zip->open($zContent->src["main"]."/_favicon/package.zip", ZipArchive::CREATE);
                $zip->extractTo($zContent->src["main"]."/_favicon");
                $zip->close();

                unlink($zContent->src["main"]."/_favicon/package.zip");

                $result["type"] = "success";
                $result["message"] = $zThis->value("Change has been made.");
            }
        
            curl_close($curl);

            die(json_encode($result));
        }
    }
}
