<?php
if (!defined('XOOPS_ROOT_PATH')) { exit(); }

define("_LCX_ADM_CONFIG",	" Configuration ");
define("_LCX_ADM_GENCONF",	"General Configuration");
define("_LCX_ADM_LOGCONF", 	"Advanced Configuration");
define("_LCX_ADM_REPCONF", 	"Report Configuration");
define("_LCX_ADM_REBUILD", 	"Re-calcurate Log Data");
define("_LCX_ADM_IMGSLCT", 	"Counter Image Selection");
define("_LCX_ADM_DBCHECK", 	"Check Database");
define("_LCX_ADM_BLOCKSADMIN", 	"My Blocks Admin");
define("_LCX_ADM_GENCONF_DESC",	"Counter Display");
define("_LCX_ADM_LOGCONF_DESC", "Log Report General Configuration");
define("_LCX_ADM_REPCONF_DESC", "Report Display");
define("_LCX_ADM_REBUILD_DESC", "Re-calcurate Log Data<br />It takes time.");
define("_LCX_ADM_IMGSLCT_DESC", "Select Counter Image(s)");
define("_LCX_ADM_DBCHECK_DESC", 	"Check and Optimaze Database");
define("_LCX_ADM_BLOCKSADMIN_DESC", 	"Blocks Admin. (Thanks to GIJOE.)");

define("_LCX_ADM_CUPBLK_SET",	"Automatic Setting Up 'Count-Up Block'");

define("_LCX_ADM_RESETCOUNT_TITLE",	"Counter Initial Value");
define("_LCX_ADM_LOGCOUNT_TITLE",	"<- Max Count Value in Log-database (For Your Information)");
define("_LCX_ADM_RESETCOUNT_DESC",	"Set initial value to start count");
define("_LCX_ADM_TIMEOFFSET_NAME",	"Time Offset (-12 .. +12)");
define("_LCX_ADM_TIMEOFFSET_DESC",	"Input Offset (Hours) to Adjust Server-Time to your Local-Time");
define("_LCX_ADM_TIMEOFFSET_SVTM",	"Server Time  ?F");
define("_LCX_ADM_TIMEOFFSET_ADTM",	"Adjusted Time?F");
define("_LCX_ADM_ADDIP_TITLE",		"Except Hostname");
define("_LCX_ADM_ADDIP_DESC",		"Set Hostname not to be on Report<br />You can use '%' as wild-card");
define("_LCX_ADM_ADDREF_TITLE",		"Except Referer");
define("_LCX_ADM_ADDREF_DESC",		"Set Referer not to be on Report<br />Referer including this string are not to be reported.");
define("_LCX_ADM_YOURHOST_TITLE",	"Your Hostname");
define("_LCX_ADM_YOURHOST_ADD",		"Set it to 'Except Hostname'");
define("_LCX_ADM_DELETEIP_TITLE",	"Excepted Hostname");
define("_LCX_ADM_DELETEIP_DESC",	"Delete Hostname from Execpting List<br />(Set Hostname to be on Report)");
define("_LCX_ADM_DELETEREF_TITLE",	"Excepted Referer");
define("_LCX_ADM_DELETEREF_DESC",	"Delete Referer from Execpting List<br />(Set Referer to be on Report)");

define("_LCX_ADM_REPORTING_TITLE",	"Reporting");
define("_LCX_ADM_REPORTING_DESC",	"Select User Type");
define("_LCX_ADM_REPORTING_ALL",	"All");
define("_LCX_ADM_REPORTING_WORBT",	"Except for Search ROBOT");
define("_LCX_ADM_REPORTING_ROBOT",	"Search ROBOT");

define("_LCX_ADM_BY_R2",	"by Referer (Summary)");
define("_LCX_ADM_BY_OS",	"by Client OS");
define("_LCX_ADM_BY_BR",	"by Client Browser List");
define("_LCX_ADM_BY_RC",	"Recent Days");
define("_LCX_ADM_BY_DR",	"by Day (Order by Count/Day)");
define("_LCX_ADM_BY_WD",	"by Day-Of-The-Week");
define("_LCX_ADM_BY_TM",	"by Time (Hour)");
define("_LCX_ADM_BY_HN",	"by Remote Host");
define("_LCX_ADM_BY_RF",	"by Referer (Recent Access)");
define("_LCX_ADM_BY_QW",	"by Search Word");
define("_LCX_ADM_BY_UN",	"by XOOPS User Name");
define("_LCX_ADM_BY_PI",	"by First Visited Page");
define("_LCX_ADM_REFLINK",	"Set Link to Referer");

define("_LCX_ADM_FOR_GUEST",	"GUEST : ");
define("_LCX_ADM_FOR_USERS",	"USERS : ");
define("_LCX_ADM_FOR_ADMIN",	"ADMIN : ");
define("_LCX_ADM_GUEST",	"All (include GUEST) ");
define("_LCX_ADM_USERS",	"Users Only ");
define("_LCX_ADM_ADMIN",	"Administrators ");
define("_LCX_ADM_NOONE",	"None ");

define("_LCX_ADM_ROWLIMIT",	"Limit or Report Rows (Top XX data)");

define("_LCX_ADM_IMGNOW",	"Current Images");
define("_LCX_ADM_STYLE",	"Font Style (SPAN-TAG)");

define("_LCX_ADM_DAY_NAME",	"Today : ");
define("_LCX_ADM_DAY_DESC",	"Count of Today");
define("_LCX_ADM_YDAY_NAME",	"Yesterday : ");
define("_LCX_ADM_YDAY_DESC",	"Count of Yesterday");
define("_LCX_ADM_WEEK_NAME",	"This Week : ");
define("_LCX_ADM_WEEK_DESC",	"Count of This Week (from Sunday)");
define("_LCX_ADM_MONTH_NAME",	"This Month : ");
define("_LCX_ADM_MONTH_DESC",	"Count of This Month");
define("_LCX_ADM_AVE_NAME",	"Average : ");
define("_LCX_ADM_AVE_DESC",	"Average of Daily Count (Since this Module Started)");
define("_LCX_ADM_IPIT_NAME",	"Count Interval");
define("_LCX_ADM_IPIT_DESC",	"Interval to Count Access from Same IP-Address (Sec.)");
define("_LCX_ADM_NOROBCNT_NAME","Omit to Count ROBOT's access");
define("_LCX_ADM_NOROBCNT_DESC","Omit to Count Access by Search-ROBOT");
define("_LCX_ADM_NOHSTCNT_NAME","Omit to Count Excepted Host");
define("_LCX_ADM_NOHSTCNT_DESC","Omit to Count Access from Report-Excepted Host<br />You Can Add or Delete Host on 'Report Display' Panel");
define("_LCX_ADM_MAXWIDTH_NAME","Max Width or Reporting Bar");
define("_LCX_ADM_MAXWIDTH_DESC","Input Maximum Size (Width) of Bar-Image on Reporting");

define("_LCX_ADM_LOGLIM_NAME",		"Limit of Log");
define("_LCX_ADM_LOGLIM_DESC",		"Limit of Log (Record Number)");
define("_LCX_ADM_USER_COOKIE_NAME",	"User by Cookies");
define("_LCX_ADM_USER_COOKIE_DESC",	"Detect User Only by Cookies");
define("_LCX_ADM_GETHOST_NAME",		"GetHostByAddress");
define("_LCX_ADM_GETHOST_DESC",		"Use 'GetHostByAddress' Function on Reporting<br />It May Cause Slow Response");

define("_LCX_ADM_BROS_NAME",	"List of Browsers");
define("_LCX_ADM_BROS_DESC",	"List of All USER_AGENT");
define("_LCX_ADM_QWORDS_NAME",	"List of Query Words");
define("_LCX_ADM_QWORDS_DESC",	"List of All Search Query Words");

define("_LCX_ADM_USEIMG",	"Counter Display");
define("_LCX_ADM_IMG",		"by IMAGE");
define("_LCX_ADM_CHR",		"by CHARACTOR");
define("_LCX_ADM_CHGIMG_NOTE",	"The images of the directory named same as the theme are used regardless of this setting.");

define ("_LCX_ADM_CHKDB_Name",		"Table Name");
define ("_LCX_ADM_CHKDB_Rows",		"Data Rows");
define ("_LCX_ADM_CHKDB_Data_length",	"Data Size");
define ("_LCX_ADM_CHKDB_Avg_row_length","Size/Rows");
define ("_LCX_ADM_CHKDB_Data_free",	"Free Area");
define ("_LCX_ADM_CHKDB_Update_time",	"Updated");
define ("_LCX_ADM_CHKDB_OPTIMIZE_DESC",	"Optimize Table");
// 4.0 admin
define("_LCX_ADM_REBUILD_START", "Start Rebuilding");
define("_LCX_ADM_REBUILD_NEXT", "Process Next Batch");
define("_LCX_ADM_REBUILD_PROGRESS", "Updating Database... Wait a while.");
define("_LCX_ADM_REBUILD_DONE", "End Of Job");
define("_LCX_ADM_REBUILD_BADPARAM", "Invalid Parameter. Please start again.");
define("_LCX_ADM_ATTACK_TITLE", "XSS Attack Checker Log");
define("_LCX_ADM_ATTACK_TIME", "TIME");
define("_LCX_ADM_ATTACK_REFERER", "REFERER");
define("_LCX_ADM_ATTACK_HOST", "REMOTE HOST");
define("_LCX_ADM_ATTACK_REQUEST", "REQUEST");
define("_LCX_ADM_ATTACK_DELETE", "Delete Attack Check Log File");
define("_LCX_ADM_STAT_COUNT", "Count");
define("_LCX_ADM_STAT_LATEST", "Latest");
define("_LCX_ADM_STAT_UA", "USER_AGENT");
define("_LCX_ADM_STAT_BROWSER", "Browser");
define("_LCX_ADM_STAT_OS", "OS");
define("_LCX_ADM_STAT_WORD", "Word");
define("_LCX_ADM_STAT_LONG", "Long Text");
define("_LCX_ADM_IMG_DEFAULT", "Default");
define("_LCX_ADM_DIGITMANIA", "Please, visit <a href=\"http://www.digitmania.holowww.com/\" target=\"_blank\" rel=\"noopener noreferrer\">Digit Mania</a> : A collection of digit styles for use with HTML counters.");
define("_LCX_ADM_STATUS_TOTAL", "Total Visits");
define("_LCX_ADM_STATUS_LOGS", "Stored Logs");
define("_LCX_ADM_STATUS_UNLIMITED", "Unlimited");
define("_LCX_ADM_STATUS_ATTACKS", "Attack Alerts");
define("_LCX_ADM_SEC_GENERAL", "Logging Options");
define("_LCX_ADM_SEC_IGNORE", "Exclusion Lists");
define("_LCX_ADM_SEC_DANGER", "Counter Baseline & Time Offset");
define("_LCX_ADM_DANGER_HINT", "Changing the initial counter or time offset directly affects baseline statistics (changing time offset clears the IP interval table and resets hourly counts).");
define("_LCX_ADM_IMG_CURRENT", "Active");
define("_LCX_ADM_IMG_DARK_BG", "Toggle dark preview background (for light/transparent digits)");
define("_LCX_ADM_STYLE_PREVIEW", "Live Preview");
define("_LCX_ADM_STYLE_PRESETS", "Style Presets");
define("_LCX_ADM_PRESET_CLEAN", "Clean Bold");
define("_LCX_ADM_PRESET_BADGE", "Navy Pill");
define("_LCX_ADM_PRESET_MONO", "Digital Mono");
define("_LCX_ADM_PRESET_CLEAR", "Clear (Use Default)");
define("_LCX_ADM_ROBOT_TAG", "Robot");
define("_LCX_ADM_UNKNOWN_TAG", "Unknown");
define("_LCX_ADM_NO_DATA", "No data available.");

