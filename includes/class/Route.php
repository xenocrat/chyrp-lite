<?php
    /**
     * Class: Route
     * Handles the routing process and other route-related tasks.
     */
    class Route {
        # String: $action
        # The current action.
        public $action = "";

        # String: $request
        # The extracted request.
        public $request = "";

        # Array: $arg
        # Clean URLs decomposed into an array of arguments.
        public $arg = array();

        # Array: $try
        # An array of actions to try until one doesn't return false.
        public $try = array();

        # Boolean: $success
        # Did <Route.init> call a successful route?
        public $success = false;

        # Object: $controller
        # The Route's Controller.
        public $controller;

        /**
         * Function: __construct
         * Parse the URL and give the controller an opportunity to determine the action.
         *
         * Parameters:
         *     $controller - The controller to use.
         */
        private function __construct(
            $controller
        ) {
            if (!in_array("Controller", class_implements($controller)))
                trigger_error(
                    __("Route was initiated with an invalid Controller."),
                    E_USER_WARNING
                );

            $config = Config::current();

            fallback($controller->feed, isset($_GET['feed']));

            # Set the contoller for this route.
            $this->controller = $controller;

            # Determining the action can be this simple if clean URLs are disabled.
            $this->action =& $_GET['action'];

            $base = ($controller->base == "") ?
                $config->url :
                $config->chyrp_url."/".$controller->base ;

            # Prepare a regex that removes the base path.
            $base_path = oneof(parse_url($base, PHP_URL_PATH), "");
            $base_path_quoted = preg_quote($base_path, "~");
            $regex = "~^{$base_path_quoted}((/)index.php)?~";

            # Extract the request.
            $this->request = preg_replace($regex, '$2', $_SERVER['REQUEST_URI']);

            # Decompose clean URLs.
            $this->arg = array_map(
                "urldecode",
                explode("/", trim($this->request, "/"))
            );

            if (
                count($_GET) > MAX_URL_PARAMETERS or
                count($this->arg) > MAX_URL_PARAMETERS
            ) {
                error(
                    __("Error"),
                    __("You ask way too much."),
                    code:400
                );
            }

            # Give the controller an opportunity to parse this route
            # and determine the action.
            $controller->parse($this);

            Trigger::current()->call("parse_route", $this);

            # Support single parameter actions without custom routes
            # or parsing by the controller.
            if (empty($this->action)) {
                if (
                    !empty($this->arg[0]) and
                    !preg_match("/[\W]/", $this->arg[0])
                ) {
                    $this->try[] = $this->arg[0];
                }
            }
        }

        /**
         * Function: init
         * Attempt to call a responder until one of them doesn't return false.
         */
        public function init(
        ): bool {
            $config = Config::current();
            $trigger = Trigger::current();
            $visitor = Visitor::current();

            $trigger->call("route_init", $this);

            if (isset($this->action))
                array_unshift($this->try, $this->action);

            foreach ($this->try as $key => $val) {
                [$method, $args] = is_numeric($key) ?
                    array($val, array()) :
                    array($key, $val) ;

                $this->action = $method;

                # Don't try to call anything except a valid PHP function.
                if (preg_match("/[\W]/", $this->action))
                    error(
                        __("Error"),
                        __("Invalid action."),
                        code:400
                    );

                # Return 403 if the visitor cannot view the site
                # and this is not an exempt action.
                if (
                    !$visitor->group->can("view_site") and
                    !$this->controller->exempt($this->action)
                ) {
                    $trigger->call("can_not_view_site");
                    show_403(
                        __("Access Denied"),
                        __("You are not allowed to view this site.")
                    );
                }

                # Log out the user if the account is not activated.
                if ($config->user_activation != User::ACTIVATION_NONE) {
                    if (logged_in() and !$visitor->approved) {
                        redirect(
                            url(
                                "logout",
                                MainController::current()
                            )
                        );
                    }
                }

                $name = strtolower(
                    str_replace(
                        "Controller",
                        "",
                        get_class($this->controller)
                    )
                );

                # This discovers responders provided by extensions.
                if (
                    $trigger->exists($name."_".$method) or
                    $trigger->exists("route_".$method)
                ) {
                    $call = $trigger->call(
                        array($name."_".$method, "route_".$method),
                        $this->controller
                    );
                } else {
                    $call = false;
                }

                if ($call !== false) {
                    $this->success = true;
                    break;
                }

                # This discovers responders native to the controller.
                if (is_callable(array($this->controller, $name."_".$method))) {
                    $response = call_user_func_array(
                        array($this->controller, $name."_".$method),
                        $args
                    );
                } else {
                    $response = false;
                }

                if ($response !== false) {
                    $this->success = true;
                    break;
                }
            }

            # Return 404 if routing failed and nothing was displayed.
            if (!$this->success and !$this->controller->displayed)
                show_404();

            # Set redirect_to for actions that visitors
            # might want to return to after they log in.
            if (
                $this->controller->displayed and
                !$this->controller->feed and
                !$this->controller->exempt($this->action) and
                empty($_POST)
            ) {
                $_SESSION['redirect_to'] = self_url();

                # Set admin_redirect_to if not a create/edit/delete action.
                if (
                    !(
                        $this->controller instanceof AdminController and
                        preg_match("/^(new|edit|write|delete)_/", $this->action)
                    )
                ) {
                    $_SESSION['admin_redirect_to'] = $_SESSION['redirect_to'];
                }
            }

            $trigger->call("route_done", $this);

            return $this->success;
        }

        /**
         * Function: url
         * Uses a controller to construct an absolute URL from a relative one.
         *
         * Parameters:
         *     $url - The relative URL. Handled as dirty if it begins with "/".
         *     $controller - The controller to use (default: <Route.controller>).
         *
         * Returns:
         *     An absolute clean or dirty URL, depending on value of
         *     <Config.clean_urls> and <Route.controller.clean_urls>.
         */
        public static function url(
            $url,
            $controller = null
        ): string {
            $config = Config::current();

            if (!isset($controller))
                $controller = Route::current()->controller;

            if (is_string($controller))
                $controller = $controller::current();

            $base = ($controller->base == "") ?
                $config->url :
                $config->chyrp_url."/".$controller->base ;

            # Assume this is a dirty URL and return it without translation.
            if (str_starts_with($url, "/"))
                return fix($base.$url, true);

            # Assume this is a clean URL and ensure it ends with a slash.
            $url = rtrim($url, "/")."/";

            # Translation is unnecessary if clean URLs are enabled
            # and the controller supports them.
            if ($config->clean_urls and $controller->clean_urls)
                return fix($base."/".$url, true);

            $urls = $controller->urls;
            Trigger::current()->filter($urls, "parse_urls", $controller);

            # Add a fallback for single parameter translations.
            $urls['|/([^/]+)/$|'] = '/?action=$1';

            # Do the translation.
            $translation = preg_replace(
                array_keys($urls),
                array_values($urls),
                "/".$url,
                1
            );

            return fix($base.$translation, true);
        }

        /**
         * Function: feed_url
         * Uses a controller to construct a feed URL from a clean or dirty URL.
         *
         * Parameters:
         *     $url - The URL to use as the basis.
         *     $controller - The controller to use (default: <Route.controller>).
         */
        public static function feed_url(
            $url,
            $controller = null
        ): string {
            $config = Config::current();
            $request = unfix($url);

            if (!isset($controller))
                $controller = Route::current()->controller;

            $clean = (
                $config->clean_urls and
                $controller->clean_urls
            );

            $feed_url = ($clean) ?
                rtrim($request, "/")."/feed/"
                :
                $request.
                (
                    str_contains($request, "?") ?
                        "&feed" :
                        "?feed"
                )
                ;

            return fix($feed_url, true);
        }

        /**
         * Function: current
         * Returns a singleton reference to the current class.
         */
        public static function & current(
            $controller = null
        ): ?self {
            static $instance = null;

            if (empty($instance) and isset($controller))
                $instance = new self($controller);

            return $instance;
        }
    }
