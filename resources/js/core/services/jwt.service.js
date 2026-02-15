const ID_TOKEN_KEY = "id_token";
const ID_USER_KEY = "auth";
const ID_SCOPE_KEY = "scope";

export const getToken = () => {
    return window.localStorage.getItem(ID_TOKEN_KEY);
};

export const saveToken = token => {
    window.localStorage.setItem(ID_TOKEN_KEY, token);
};

export const saveScope = scopes => {
    window.localStorage.setItem(ID_SCOPE_KEY, JSON.stringify(scopes));
};

export const destroyScope = () => {
    window.localStorage.removeItem(ID_SCOPE_KEY);
};

export const getScopes = () => {
    return JSON.parse(window.localStorage.getItem(ID_SCOPE_KEY));
};

export const destroyToken = () => {
    window.localStorage.removeItem(ID_TOKEN_KEY);
};

export const saveUser = auth => {
    window.localStorage.setItem(ID_USER_KEY, JSON.stringify(auth));
    window.localStorage.setItem('country', auth.current_country);
};

export const destroyUser = () => {
    window.localStorage.removeItem(ID_USER_KEY);
    window.localStorage.removeItem('country');
};

export const getUser = () => {
    return JSON.parse(window.localStorage.getItem(ID_USER_KEY));
};


export default {getToken, saveToken, destroyToken, saveUser, destroyUser, getUser, saveScope, destroyScope, getScopes};

