<?php
namespace Yoctopuce\YoctoAPI;

/**
 * YMicroPython Class: MicroPython interpreter control interface
 *
 * The YMicroPython class provides control of the MicroPython interpreter
 * that can be found on some Yoctopuce devices.
 */
class YMicroPython extends YFunction
{
    const LASTMSG_INVALID = YAPI::INVALID_STRING;
    const HEAPUSAGE_INVALID = YAPI::INVALID_UINT;
    const HEAPFRAG_INVALID = YAPI::INVALID_UINT;
    const XHEAPUSAGE_INVALID = YAPI::INVALID_UINT;
    const STACKUSAGE_INVALID = YAPI::INVALID_UINT;
    const VMSTATE_UNAVAILABLE = 0;
    const VMSTATE_RESET = 1;
    const VMSTATE_PENDING = 2;
    const VMSTATE_RUNNING = 3;
    const VMSTATE_PAUSED = 4;
    const VMSTATE_IDLE = 5;
    const VMSTATE_ERROR = 6;
    const VMSTATE_INVALID = -1;
    const CURRENTSCRIPT_INVALID = YAPI::INVALID_STRING;
    const STARTUPSCRIPT_INVALID = YAPI::INVALID_STRING;
    const STARTUPDELAY_INVALID = YAPI::INVALID_DOUBLE;
    const DEBUGMODE_OFF = 0;
    const DEBUGMODE_ON = 1;
    const DEBUGMODE_INVALID = -1;
    const COMMAND_INVALID = YAPI::INVALID_STRING;
    //--- (end of generated code: YMicroPython declaration)

    //--- (generated code: YMicroPython attributes)
    protected string $_lastMsg = self::LASTMSG_INVALID;        // Text
    protected int $_heapUsage = self::HEAPUSAGE_INVALID;      // Percent
    protected int $_heapFrag = self::HEAPFRAG_INVALID;       // Percent
    protected int $_xheapUsage = self::XHEAPUSAGE_INVALID;     // Percent
    protected int $_stackUsage = self::STACKUSAGE_INVALID;     // Percent
    protected int $_vmState = self::VMSTATE_INVALID;        // VmState
    protected string $_currentScript = self::CURRENTSCRIPT_INVALID;  // Text
    protected string $_startupScript = self::STARTUPSCRIPT_INVALID;  // Text
    protected float $_startupDelay = self::STARTUPDELAY_INVALID;   // MeasureVal
    protected int $_debugMode = self::DEBUGMODE_INVALID;      // OnOff
    protected string $_command = self::COMMAND_INVALID;        // Text
    protected mixed $_logCallback = null;                         // YMicroPythonLogCallback
    protected bool $_isFirstCb = false;                        // bool
    protected int $_prevCbPos = 0;                            // int
    protected int $_logPos = 0;                            // int
    protected string $_prevPartialLog = "";                           // str

    //--- (end of generated code: YMicroPython attributes)

    function __construct(string $str_func)
    {
        //--- (generated code: YMicroPython constructor)
        parent::__construct($str_func);
        $this->_className = 'MicroPython';

        //--- (end of generated code: YMicroPython constructor)
    }

    //--- (generated code: YMicroPython implementation)

    function _parseAttr(string $name, mixed $val): int
    {
        switch ($name) {
        case 'lastMsg':
            $this->_lastMsg = $val;
            return 1;
        case 'heapUsage':
            $this->_heapUsage = intval($val);
            return 1;
        case 'heapFrag':
            $this->_heapFrag = intval($val);
            return 1;
        case 'xheapUsage':
            $this->_xheapUsage = intval($val);
            return 1;
        case 'stackUsage':
            $this->_stackUsage = intval($val);
            return 1;
        case 'vmState':
            $this->_vmState = intval($val);
            return 1;
        case 'currentScript':
            $this->_currentScript = $val;
            return 1;
        case 'startupScript':
            $this->_startupScript = $val;
            return 1;
        case 'startupDelay':
            $this->_startupDelay = round($val / 65.536) / 1000.0;
            return 1;
        case 'debugMode':
            $this->_debugMode = intval($val);
            return 1;
        case 'command':
            $this->_command = $val;
            return 1;
        }
        return parent::_parseAttr($name, $val);
    }

    /**
     * Returns the last message produced by a python script.
     *
     * @return string  a string corresponding to the last message produced by a python script
     *
     * On failure, throws an exception or returns YMicroPython::LASTMSG_INVALID.
     * @throws YAPI_Exception on error
     */
    public function get_lastMsg(): string
    {
        // $res                    is a string;
        if ($this->_cacheExpiration <= YAPI::GetTickCount()) {
            if ($this->load(YAPI::$_yapiContext->GetCacheValidity()) != YAPI::SUCCESS) {
                return self::LASTMSG_INVALID;
            }
        }
        $res = $this->_lastMsg;
        return $res;
    }

    /**
     * Returns the percentage of MicroPython main memory in use,
     * as observed at the end of the last garbage collection.
     *
     * @return int  an integer corresponding to the percentage of MicroPython main memory in use,
     *         as observed at the end of the last garbage collection
     *
     * On failure, throws an exception or returns YMicroPython::HEAPUSAGE_INVALID.
     * @throws YAPI_Exception on error
     */
    public function get_heapUsage(): int
    {
        // $res                    is a int;
        if ($this->_cacheExpiration <= YAPI::GetTickCount()) {
            if ($this->load(YAPI::$_yapiContext->GetCacheValidity()) != YAPI::SUCCESS) {
                return self::HEAPUSAGE_INVALID;
            }
        }
        $res = $this->_heapUsage;
        return $res;
    }

    /**
     * Returns the fragmentation ratio of MicroPython main memory,
     * as observed at the end of the last garbage collection.
     *
     * @return int  an integer corresponding to the fragmentation ratio of MicroPython main memory,
     *         as observed at the end of the last garbage collection
     *
     * On failure, throws an exception or returns YMicroPython::HEAPFRAG_INVALID.
     * @throws YAPI_Exception on error
     */
    public function get_heapFrag(): int
    {
        // $res                    is a int;
        if ($this->_cacheExpiration <= YAPI::GetTickCount()) {
            if ($this->load(YAPI::$_yapiContext->GetCacheValidity()) != YAPI::SUCCESS) {
                return self::HEAPFRAG_INVALID;
            }
        }
        $res = $this->_heapFrag;
        return $res;
    }

    /**
     * Returns the percentage of MicroPython external memory in use,
     * as observed at the end of the last garbage collection.
     *
     * @return int  an integer corresponding to the percentage of MicroPython external memory in use,
     *         as observed at the end of the last garbage collection
     *
     * On failure, throws an exception or returns YMicroPython::XHEAPUSAGE_INVALID.
     * @throws YAPI_Exception on error
     */
    public function get_xheapUsage(): int
    {
        // $res                    is a int;
        if ($this->_cacheExpiration <= YAPI::GetTickCount()) {
            if ($this->load(YAPI::$_yapiContext->GetCacheValidity()) != YAPI::SUCCESS) {
                return self::XHEAPUSAGE_INVALID;
            }
        }
        $res = $this->_xheapUsage;
        return $res;
    }

    /**
     * Returns the maximum percentage of MicroPython call stack in use,
     * as observed at the end of the last garbage collection.
     *
     * @return int  an integer corresponding to the maximum percentage of MicroPython call stack in use,
     *         as observed at the end of the last garbage collection
     *
     * On failure, throws an exception or returns YMicroPython::STACKUSAGE_INVALID.
     * @throws YAPI_Exception on error
     */
    public function get_stackUsage(): int
    {
        // $res                    is a int;
        if ($this->_cacheExpiration <= YAPI::GetTickCount()) {
            if ($this->load(YAPI::$_yapiContext->GetCacheValidity()) != YAPI::SUCCESS) {
                return self::STACKUSAGE_INVALID;
            }
        }
        $res = $this->_stackUsage;
        return $res;
    }

    /**
     * Returns the current state of the virtual machine.
     *
     * @return int  a value among YMicroPython::VMSTATE_UNAVAILABLE, YMicroPython::VMSTATE_RESET,
     * YMicroPython::VMSTATE_PENDING, YMicroPython::VMSTATE_RUNNING, YMicroPython::VMSTATE_PAUSED,
     * YMicroPython::VMSTATE_IDLE and YMicroPython::VMSTATE_ERROR corresponding to the current state of the
     * virtual machine
     *
     * On failure, throws an exception or returns YMicroPython::VMSTATE_INVALID.
     * @throws YAPI_Exception on error
     */
    public function get_vmState(): int
    {
        // $res                    is a enumVMSTATE;
        if ($this->_cacheExpiration <= YAPI::GetTickCount()) {
            if ($this->load(YAPI::$_yapiContext->GetCacheValidity()) != YAPI::SUCCESS) {
                return self::VMSTATE_INVALID;
            }
        }
        $res = $this->_vmState;
        return $res;
    }

    /**
     * Returns the name of currently active script, if any.
     *
     * @return string  a string corresponding to the name of currently active script, if any
     *
     * On failure, throws an exception or returns YMicroPython::CURRENTSCRIPT_INVALID.
     * @throws YAPI_Exception on error
     */
    public function get_currentScript(): string
    {
        // $res                    is a string;
        if ($this->_cacheExpiration <= YAPI::GetTickCount()) {
            if ($this->load(YAPI::$_yapiContext->GetCacheValidity()) != YAPI::SUCCESS) {
                return self::CURRENTSCRIPT_INVALID;
            }
        }
        $res = $this->_currentScript;
        return $res;
    }

    /**
     * Stops current running script, and/or selects a script to run immediately in a
     * fresh new environment. If the MicroPython interpreter is busy running a script,
     * this function will abort it immediately and reset the execution environment.
     * If a non-empty string is given as argument, the new script will be started.
     *
     * @param string $newval : a string
     *
     * @return int  YAPI::SUCCESS if the call succeeds.
     *
     * On failure, throws an exception or returns a negative error code.
     * @throws YAPI_Exception on error
     */
    public function set_currentScript(string $newval): int
    {
        $rest_val = $newval;
        return $this->_setAttr("currentScript", $rest_val);
    }

    /**
     * Returns the name of the script to run when the device is powered on.
     *
     * @return string  a string corresponding to the name of the script to run when the device is powered on
     *
     * On failure, throws an exception or returns YMicroPython::STARTUPSCRIPT_INVALID.
     * @throws YAPI_Exception on error
     */
    public function get_startupScript(): string
    {
        // $res                    is a string;
        if ($this->_cacheExpiration <= YAPI::GetTickCount()) {
            if ($this->load(YAPI::$_yapiContext->GetCacheValidity()) != YAPI::SUCCESS) {
                return self::STARTUPSCRIPT_INVALID;
            }
        }
        $res = $this->_startupScript;
        return $res;
    }

    /**
     * Changes the script to run when the device is powered on.
     * Remember to call the saveToFlash() method of the module if the
     * modification must be kept.
     *
     * @param string $newval : a string corresponding to the script to run when the device is powered on
     *
     * @return int  YAPI::SUCCESS if the call succeeds.
     *
     * On failure, throws an exception or returns a negative error code.
     * @throws YAPI_Exception on error
     */
    public function set_startupScript(string $newval): int
    {
        $rest_val = $newval;
        return $this->_setAttr("startupScript", $rest_val);
    }

    /**
     * Changes the wait time before running the startup script on power on, between 0.1
     * second and 25 seconds. Remember to call the saveToFlash() method of the
     * module if the modification must be kept.
     *
     * @param float $newval : a floating point number corresponding to the wait time before running the
     * startup script on power on, between 0.1
     *         second and 25 seconds
     *
     * @return int  YAPI::SUCCESS if the call succeeds.
     *
     * On failure, throws an exception or returns a negative error code.
     * @throws YAPI_Exception on error
     */
    public function set_startupDelay(float $newval): int
    {
        $rest_val = strval(round($newval * 65536.0));
        return $this->_setAttr("startupDelay", $rest_val);
    }

    /**
     * Returns the wait time before running the startup script on power on,
     * measured in seconds.
     *
     * @return float  a floating point number corresponding to the wait time before running the startup
     * script on power on,
     *         measured in seconds
     *
     * On failure, throws an exception or returns YMicroPython::STARTUPDELAY_INVALID.
     * @throws YAPI_Exception on error
     */
    public function get_startupDelay(): float
    {
        // $res                    is a double;
        if ($this->_cacheExpiration <= YAPI::GetTickCount()) {
            if ($this->load(YAPI::$_yapiContext->GetCacheValidity()) != YAPI::SUCCESS) {
                return self::STARTUPDELAY_INVALID;
            }
        }
        $res = $this->_startupDelay;
        return $res;
    }

    /**
     * Returns the activation state of MicroPython debugging interface.
     *
     * @return int  either YMicroPython::DEBUGMODE_OFF or YMicroPython::DEBUGMODE_ON, according to the
     * activation state of MicroPython debugging interface
     *
     * On failure, throws an exception or returns YMicroPython::DEBUGMODE_INVALID.
     * @throws YAPI_Exception on error
     */
    public function get_debugMode(): int
    {
        // $res                    is a enumONOFF;
        if ($this->_cacheExpiration <= YAPI::GetTickCount()) {
            if ($this->load(YAPI::$_yapiContext->GetCacheValidity()) != YAPI::SUCCESS) {
                return self::DEBUGMODE_INVALID;
            }
        }
        $res = $this->_debugMode;
        return $res;
    }

    /**
     * Changes the activation state of MicroPython debugging interface.
     *
     * @param int $newval : either YMicroPython::DEBUGMODE_OFF or YMicroPython::DEBUGMODE_ON, according to
     * the activation state of MicroPython debugging interface
     *
     * @return int  YAPI::SUCCESS if the call succeeds.
     *
     * On failure, throws an exception or returns a negative error code.
     * @throws YAPI_Exception on error
     */
    public function set_debugMode(int $newval): int
    {
        $rest_val = strval($newval);
        return $this->_setAttr("debugMode", $rest_val);
    }

    /**
     * @throws YAPI_Exception on error
     */
    public function get_command(): string
    {
        // $res                    is a string;
        if ($this->_cacheExpiration <= YAPI::GetTickCount()) {
            if ($this->load(YAPI::$_yapiContext->GetCacheValidity()) != YAPI::SUCCESS) {
                return self::COMMAND_INVALID;
            }
        }
        $res = $this->_command;
        return $res;
    }

    /**
     * @throws YAPI_Exception
     */
    public function set_command(string $newval): int
    {
        $rest_val = $newval;
        return $this->_setAttr("command", $rest_val);
    }

    /**
     * Retrieves a MicroPython interpreter for a given identifier.
     * The identifier can be specified using several formats:
     *
     * - FunctionLogicalName
     * - ModuleSerialNumber.FunctionIdentifier
     * - ModuleSerialNumber.FunctionLogicalName
     * - ModuleLogicalName.FunctionIdentifier
     * - ModuleLogicalName.FunctionLogicalName
     *
     *
     * This function does not require that the MicroPython interpreter is online at the time
     * it is invoked. The returned object is nevertheless valid.
     * Use the method isOnline() to test if the MicroPython interpreter is
     * indeed online at a given time. In case of ambiguity when looking for
     * a MicroPython interpreter by logical name, no error is notified: the first instance
     * found is returned. The search is performed first by hardware name,
     * then by logical name.
     *
     * If a call to this object's is_online() method returns FALSE although
     * you are certain that the matching device is plugged, make sure that you did
     * call registerHub() at application initialization time.
     *
     * @param string $func : a string that uniquely characterizes the MicroPython interpreter, for instance
     *         MyDevice.microPython.
     *
     * @return YMicroPython  a YMicroPython object allowing you to drive the MicroPython interpreter.
     */
    public static function FindMicroPython(string $func): YMicroPython
    {
        // $obj                    is a YMicroPython;
        $obj = YFunction::_FindFromCache('MicroPython', $func);
        if ($obj == null) {
            $obj = new YMicroPython($func);
            YFunction::_AddToCache('MicroPython', $func, $obj);
        }
        return $obj;
    }

    /**
     * Submit a short expression to MicroPython interpreter, and return
     * the output produced by its evaluation.
     *
     * There is no implicit reset of the MicroPython virtual machine
     * with this function: all global symbols defined by code that
     * has run since last reset can be accessed freely. But if the
     * interpreter is not at rest when the function is invoked, the
     * call will fail.
     *
     * Use method reset() if you need to start
     * from a fresh environment before starting the evaluation.
     *
     * The expression is limited to about 120 ASCII characters.
     * If you need to evaluate more complex code, use the exec()
     * method to define it as a function, check for exec completion
     * using get_vmState() and then use eval()
     * actually run that function and capture its output.
     *
     * @param string $pythonExpr : Short Python expression to be evaluated
     *
     * @return string  YAPI::SUCCESS if the call succeeds.
     *
     * On failure, throws an exception or returns a negative error code.
     * @throws YAPI_Exception on error
     */
    public function eval(string $pythonExpr): string
    {
        // $state                  is a str;
        // $content                is a bin;
        // $endPos                 is a int;
        // $lenLen                 is a int;
        // $lenStr                 is a str;
        // $res                    is a int;
        // $url                    is a str;
        // $contentStr             is a str;
        // Make sure the VM is ready to handle the evaluation

        $state = substr($this->get_advertisedValue(), 0, 1);
        if (!(YAPI::Ystrpos('zix',$state) >= 0)) return $this->_throw(YAPI::DEVICE_BUSY,'MicroPython VM is not at rest','');
        // Retrieve current MicroPython console position (avoid transmitting current content if possible)
        $content = $this->_download('mpy.txt?pos=2111222333');
        $endPos = strlen($content) - 1;
        while (($endPos >= 0) && (ord($content[$endPos]) != 64)) {
            $endPos = $endPos - 1;
        }
        if (!($endPos > 0)) return $this->_throw(YAPI::IO_ERROR,'failed to download MicroPython logs','');
        $lenLen = strlen($content) - $endPos - 1;
        $lenStr = YAPI::Yutf2str($content, $endPos + 1, $lenLen);
        // trigger the evaluation
        $res = $this->set_command(sprintf('?%s', $pythonExpr));
        if (!($res == YAPI::SUCCESS)) return $this->_throw($res,'failed to trigger evaluation','');
        // wait for the evaluation to complete
        $state = substr($this->get_advertisedValue(), 0, 1);
        while (YAPI::Ystrpos('ix',$state) < 0) {
            YAPI::Sleep(50);
            $state = substr($this->get_advertisedValue(), 0, 1);
        }
        // download the logs after the evaluation
        $url = sprintf('mpy.txt?pos=%s', $lenStr);
        $content = $this->_download($url);
        $endPos = strlen($content) - 1;
        while (($endPos >= 0) && (ord($content[$endPos]) != 64)) {
            $endPos = $endPos - 1;
        }
        if (!($endPos > 0)) return $this->_throw(YAPI::IO_ERROR,'failed to download MicroPython logs','');
        $contentStr = YAPI::Yutf2str($content, 0, $endPos - 1);
        return $contentStr;
    }

    /**
     * Submit Python code for execution in the MicroPython interpreter.
     * If the MicroPython interpreter is busy, this function will
     * block until it becomes available. The code is then uploaded,
     * compiled unless it is already a MicroPython precompiled file,
     * and executed on the fly, without beeing stored on the device
     * filesystem. This method does not wait for the completion
     * if the code execution.
     *
     * There is no implicit reset of the MicroPython interpreter with
     * this function. Use method reset() if you need to start
     * from a fresh environment to run your code.
     *
     * Note that although MicroPython is mostly compatible with recent Python 3.x
     * interpreters, the limited ressources on the device impose some restrictions,
     * in particular regarding the libraries that can be used. Please refer to
     * the documentation for more details.
     *
     * @param string $codeName : name of the code buffer, with a .py extension
     *         for source code and a .mpy extension for a precompiled file.
     * @param string $mpyCode : binary buffer containing MicroPython code to execute
     *
     * @return int  YAPI::SUCCESS if the call succeeds.
     *
     * On failure, throws an exception or returns a negative error code.
     * @throws YAPI_Exception on error
     */
    public function exec(string $codeName, string $mpyCode): int
    {
        // $fullname               is a str;
        // $res                    is a int;
        $fullname = sprintf('mpy:%s', $codeName);
        $res = $this->_upload($fullname, $mpyCode);
        return $res;
    }

    /**
     * Stops current execution, and reset the MicroPython interpreter to initial state.
     * All global variables are cleared, and all imports are forgotten.
     *
     * @return int  YAPI::SUCCESS if the call succeeds.
     *
     * On failure, throws an exception or returns a negative error code.
     * @throws YAPI_Exception on error
     */
    public function reset(): int
    {
        // $res                    is a int;
        // $state                  is a str;

        $res = $this->set_command('Z');
        if (!($res == YAPI::SUCCESS)) return $this->_throw(YAPI::IO_ERROR,'unable to trigger MicroPython reset',YAPI::IO_ERROR);
        // Wait until the reset is effective
        $state = substr($this->get_advertisedValue(), 0, 1);
        while (!($state == 'z')) {
            YAPI::Sleep(50);
            $state = substr($this->get_advertisedValue(), 0, 1);
        }
        return YAPI::SUCCESS;
    }

    /**
     * Reset the MicroPython interpreter to its initial state, and start the specified
     * program, which must have been previously uploaded to the device.
     *
     * @param string $codeFileName : filename of the MicroPython code to run
     *
     * @return int  YAPI::SUCCESS if the call succeeds.
     *
     * On failure, throws an exception or returns a negative error code.
     * @throws YAPI_Exception on error
     */
    public function run(string $codeFileName): int
    {
        // $currentScript          is a str;

        $currentScript = $this->get_currentScript();
        if ($currentScript == $codeFileName) {
            // set_currentScript does nothing when the script name is unchanged,
            // so in $this case we need to force a VM reset
            $this->set_command('Z');
        }
        return $this->set_currentScript($codeFileName);
    }

    /**
     * Clears MicroPython interpreter console log buffer.
     *
     * @return int  YAPI::SUCCESS if the call succeeds.
     *
     * On failure, throws an exception or returns a negative error code.
     * @throws YAPI_Exception on error
     */
    public function clearLogs(): int
    {
        // $res                    is a int;

        $res = $this->set_command('z');
        return $res;
    }

    /**
     * Returns a string with last logs of the MicroPython interpreter.
     * This method return only logs that are still in the module.
     *
     * @return string  a string with last MicroPython logs.
     *         On failure, throws an exception or returns  YAPI::INVALID_STRING.
     * @throws YAPI_Exception on error
     */
    public function get_lastLogs(): string
    {
        // $buff                   is a bin;
        // $bufflen                is a int;

        $buff = $this->_download('mpy.txt');
        $bufflen = strlen($buff) - 1;
        while (($bufflen > 0) && (ord($buff[$bufflen]) != 64)) {
            $bufflen = $bufflen - 1;
        }
        return YAPI::Yutf2str($buff, 0, $bufflen);
    }

    /**
     * Registers a device log callback function. This callback will be called each time
     * microPython sends a new log message.
     *
     * @param callable $callback : the callback function to invoke, or a null pointer.
     *         The callback function should take two arguments:
     *         the module object that emitted the log message,
     *         and the character string containing the log.
     *         On failure, throws an exception or returns a negative error code.
     * @throws YAPI_Exception on error
     */
    public function registerLogCallback(mixed $callback): int
    {
        // $serial                 is a str;

        $serial = $this->get_serialNumber();
        if ($serial == YAPI::INVALID_STRING) {
            return YAPI::DEVICE_NOT_FOUND;
        }
        $this->_logCallback = $callback;
        $this->_isFirstCb = true;
        if (!is_null($callback)) {
            $this->registerValueCallback('yInternalEventCallback');
        } else {
            $this->registerValueCallback(null);
        }
        return 0;
    }

    /**
     * @throws YAPI_Exception on error
     */
    public function get_logCallback(): mixed
    {
        return $this->_logCallback;
    }

    /**
     * @throws YAPI_Exception on error
     */
    public function _internalEventHandler(string $cbVal): int
    {
        // $cbPos                  is a int;
        // $cbDPos                 is a int;
        // $url                    is a str;
        // $content                is a bin;
        // $endPos                 is a int;
        // $lenLen                 is a int;
        // $lenStr                 is a str;
        // $msgPos                 is a int;
        // $msgEnd                 is a int;
        // $logMsg                 is a str;
        // detect possible power cycle of the reader to clear event pointer
        $cbPos = hexdec(substr($cbVal, 1, strlen($cbVal)-1));
        $cbDPos = (($cbPos - $this->_prevCbPos) & 0xfffff);
        $this->_prevCbPos = $cbPos;
        if ($cbDPos > 65536) {
            $this->_logPos = 0;
        }
        if (!(!is_null($this->_logCallback))) {
            return YAPI::SUCCESS;
        }
        if ($this->_isFirstCb) {
            // use first emulated value callback caused by registerValueCallback:
            // to retrieve current logs position
            $this->_logPos = 0;
            $this->_prevPartialLog = '';
            $url = 'mpy.txt';
        } else {
            // load all messages since previous call
            $url = sprintf('mpy.txt?pos=%d', $this->_logPos);
        }

        $content = $this->_download($url);
        // look for new position indicator at end of logs
        $endPos = strlen($content) - 1;
        while (($endPos >= 0) && (ord($content[$endPos]) != 64)) {
            $endPos = $endPos - 1;
        }
        if (!($endPos > 0)) return $this->_throw(YAPI::IO_ERROR,'fail to download MicroPython logs',YAPI::IO_ERROR);
        $lenLen = strlen($content) - $endPos - 1;
        $lenStr = YAPI::Yutf2str($content, $endPos + 1, $lenLen);
        // update processed event position pointer
        $this->_logPos = intVal($lenStr);
        if ($this->_isFirstCb) {
            // don't generate callbacks log messages before call to registerLogCallback
            $this->_isFirstCb = false;
            return YAPI::SUCCESS;
        }
        $endPos = $endPos - 1;
        if (!(ord($content[$endPos]) == 10)) return $this->_throw(YAPI::IO_ERROR,'fail to download MicroPython logs',YAPI::IO_ERROR);
        if ($endPos == 0) {
            return YAPI::SUCCESS;
        }
        // now generate callbacks for each complete log line
        $msgPos = 0;
        $msgEnd = 0;
        while (($msgEnd < $endPos) && (ord($content[$msgEnd]) != 10)) {
            $msgEnd = $msgEnd + 1;
        }
        $logMsg = YAPI::Yutf2str($content, $msgPos, $msgEnd - $msgPos);
        $logMsg = sprintf('%s%s', $this->_prevPartialLog, $logMsg);
        if ($msgEnd < $endPos) {
            if (!is_null($this->_logCallback)) {
                call_user_func($this->_logCallback, $this, $logMsg);
            }
        } else {
            $this->_prevPartialLog = $logMsg;
        }
        while ($msgEnd < $endPos) {
            $msgPos = $msgEnd + 1;
            $msgEnd = $msgPos;
            while (($msgEnd < $endPos) && (ord($content[$msgEnd]) != 10)) {
                $msgEnd = $msgEnd + 1;
            }
            $logMsg = YAPI::Yutf2str($content, $msgPos, $msgEnd - $msgPos);
            if ($msgEnd < $endPos) {
                if (!is_null($this->_logCallback)) {
                    call_user_func($this->_logCallback, $this, $logMsg);
                }
            } else {
                $this->_prevPartialLog = $logMsg;
            }
        }
        return YAPI::SUCCESS;
    }

    /**
     * @throws YAPI_Exception
     */
    public function lastMsg(): string
{
    return $this->get_lastMsg();
}

    /**
     * @throws YAPI_Exception
     */
    public function heapUsage(): int
{
    return $this->get_heapUsage();
}

    /**
     * @throws YAPI_Exception
     */
    public function heapFrag(): int
{
    return $this->get_heapFrag();
}

    /**
     * @throws YAPI_Exception
     */
    public function xheapUsage(): int
{
    return $this->get_xheapUsage();
}

    /**
     * @throws YAPI_Exception
     */
    public function stackUsage(): int
{
    return $this->get_stackUsage();
}

    /**
     * @throws YAPI_Exception
     */
    public function vmState(): int
{
    return $this->get_vmState();
}

    /**
     * @throws YAPI_Exception
     */
    public function currentScript(): string
{
    return $this->get_currentScript();
}

    /**
     * @throws YAPI_Exception
     */
    public function setCurrentScript(string $newval): int
{
    return $this->set_currentScript($newval);
}

    /**
     * @throws YAPI_Exception
     */
    public function startupScript(): string
{
    return $this->get_startupScript();
}

    /**
     * @throws YAPI_Exception
     */
    public function setStartupScript(string $newval): int
{
    return $this->set_startupScript($newval);
}

    /**
     * @throws YAPI_Exception
     */
    public function setStartupDelay(float $newval): int
{
    return $this->set_startupDelay($newval);
}

    /**
     * @throws YAPI_Exception
     */
    public function startupDelay(): float
{
    return $this->get_startupDelay();
}

    /**
     * @throws YAPI_Exception
     */
    public function debugMode(): int
{
    return $this->get_debugMode();
}

    /**
     * @throws YAPI_Exception
     */
    public function setDebugMode(int $newval): int
{
    return $this->set_debugMode($newval);
}

    /**
     * @throws YAPI_Exception
     */
    public function command(): string
{
    return $this->get_command();
}

    /**
     * @throws YAPI_Exception
     */
    public function setCommand(string $newval): int
{
    return $this->set_command($newval);
}

    /**
     * Continues the enumeration of MicroPython interpreters started using yFirstMicroPython().
     * Caution: You can't make any assumption about the returned MicroPython interpreters order.
     * If you want to find a specific a MicroPython interpreter, use MicroPython.findMicroPython()
     * and a hardwareID or a logical name.
     *
     * @return ?YMicroPython  a pointer to a YMicroPython object, corresponding to
     *         a MicroPython interpreter currently online, or a null pointer
     *         if there are no more MicroPython interpreters to enumerate.
     */
    public function nextMicroPython(): ?YMicroPython
    {
        $resolve = YAPI::resolveFunction($this->_className, $this->_func);
        if ($resolve->errorType != YAPI::SUCCESS) {
            return null;
        }
        $next_hwid = YAPI::getNextHardwareId($this->_className, $resolve->result);
        if ($next_hwid == null) {
            return null;
        }
        return self::FindMicroPython($next_hwid);
    }

    /**
     * Starts the enumeration of MicroPython interpreters currently accessible.
     * Use the method YMicroPython::nextMicroPython() to iterate on
     * next MicroPython interpreters.
     *
     * @return ?YMicroPython  a pointer to a YMicroPython object, corresponding to
     *         the first MicroPython interpreter currently online, or a null pointer
     *         if there are none.
     */
    public static function FirstMicroPython(): ?YMicroPython
    {
        $next_hwid = YAPI::getFirstHardwareId('MicroPython');
        if ($next_hwid == null) {
            return null;
        }
        return self::FindMicroPython($next_hwid);
    }

    //--- (end of generated code: YMicroPython implementation)

}
