// Leva para o endereço seguro antes de a pessoa digitar a senha
if (location.protocol === 'http:' && !['localhost', '127.0.0.1', '[::1]'].includes(location.hostname)) {
    location.replace('https:' + location.href.slice('http:'.length));
}
