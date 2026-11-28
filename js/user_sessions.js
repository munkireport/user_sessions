var formatUserSessionsEvent = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        value = col.text();
    value = value == 'login' ? i18n.t('user_sessions.login') :
    value = value == 'sshlogin' ? i18n.t('user_sessions.sshlogin') :
    value = value == 'reboot' ? i18n.t('user_sessions.reboot') :
    value = value == 'shutdown' ? i18n.t('user_sessions.shutdown') :
    (value === 'logout' ? i18n.t('user_sessions.logout') : value);
    col.html(value);
}

// Match PHP: always format (including 0 / NaN)
var formatUserSessionsTime = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        event = parseInt(col.html(), 10),
        date = new Date(event * 1000);
    col.html('<span title="' + moment(date).format('llll') + '">'+moment(date).fromNow()+'</span>');
}
