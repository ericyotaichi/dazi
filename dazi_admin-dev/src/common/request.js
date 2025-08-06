import axios from "axios";
import store from "@/store/index.js";
import router from "@/router/index";
import { GetCookie, DeleteCookie } from "@/common/cookie";

let baseURL = process.env.VUE_APP_BASE_API;
// 建立axios例項
const service = axios.create({
  baseURL: baseURL,
  timeout: 600000, // 請求超時時間
  headers: {
    "Content-Type": "application/json;charset=UTF-8",
  },
});
// 顯示訊息
const setDialog = (content) => {
  store.commit("SetDialog", {
    title: "訊息",
    content: content,
    status: true,
  });
};
// 登出
const logout = () => {
  DeleteCookie("user_token");
  DeleteCookie("user_data");
  router.push("/login");
};

const err = (error) => {
  store.commit("SetLoading", false);
  if (error.response) {
    let data = error.response.data;
    console.log(`message: ${data.msg}`);
    // 若發生權限錯誤則要求重新登入
    // 可能是沒有登入或是token過期
    if (error.response.data.code == 401) {
      router.push("/login");
      logout();
      setDialog("會員憑證過期，請重新登入");
    }
    if (error.response.data.code == 302) {
      logout();
      setDialog("會員憑證過期，請重新登入");
    }
    if (error.response.data.code == 404) {
      setDialog("服務路徑不存在");
    }
  }
  // Promise.reject(error);
  return error;
};

// request攔截器
service.interceptors.request.use(
  (config) => {
    // 若有登入會員，則帶入token
    const token = GetCookie("user_token");
    if (token) {
      config.headers["Authorization"] = "Bearer " + token;
    }
    store.commit("SetLoading", true);
    return config;
  },
  (error) => {
    return error;
  }
);
// response攔截器
service.interceptors.response.use(
  (response) => {
    const { config } = response;
    if (response.data.msg) {
      response.data.Msg = response.data.msg;
      delete response.data.msg;
    }

    store.commit("SetLoading", false);
    if (config.errorHandler) {
      if (response.data.code == 401) {
        router.push("/login");
        logout();
        setDialog("會員憑證過期，請重新登入");
      } else if (response.data.code == 302) {
        logout();
        setDialog("會員憑證過期，請重新登入");
      }
    }
    return response.data;
  },
  (error) => {
    err(error);
    return error.response.data;
  }
);

/*
 *  get請求
 *  url:請求地址
 *  params:引數
 * */
export function get(url, params = {}, errorHandler = true) {
  return new Promise((resolve, reject) => {
    service({
      url: url,
      method: "get",
      params: params,
      errorHandler: errorHandler,
    })
      .then((response) => {
        resolve(response);
      })
      .catch((error) => {
        reject(error);
      });
  });
}

/*
 *  post請求
 *  url:請求地址
 *  params:引數
 * */
export function post(url, params = {}) {
  return new Promise((resolve, reject) => {
    service({
      url: url,
      method: "post",
      data: params,
    })
      .then((response) => {
        resolve(response);
      })
      .catch((error) => {
        reject(error);
      });
  });
}

/*
 *  put請求
 *  url:請求地址
 *  params:引數
 * */
export function put(url, params = {}) {
  return new Promise((resolve, reject) => {
    service({
      url: url,
      method: "put",
      data: params,
    })
      .then((response) => {
        resolve(response);
      })
      .catch((error) => {
        reject(error);
      });
  });
}

/*
 *  patch請求
 *  url:請求地址
 *  params:引數
 * */
export function patch(url, params = {}) {
  return new Promise((resolve, reject) => {
    service({
      url: url,
      method: "patch",
      data: params,
      headers: {
        "Content-Type": "multipart/form-data;charset=UTF-8",
      },
    })
      .then((response) => {
        resolve(response);
      })
      .catch((error) => {
        reject(error);
      });
  });
}

/*
 *  delete請求
 *  url:請求地址
 *  params:引數
 * */
export function del(url, params = {}) {
  return new Promise((resolve, reject) => {
    service({
      url: url,
      method: "delete",
      data: params,
      headers: {
        "Content-Type": "multipart/form-data;charset=UTF-8",
      },
    })
      .then((response) => {
        resolve(response);
      })
      .catch((error) => {
        reject(error);
      });
  });
}

/*
 *  post_form請求
 *  url:請求地址
 *  params:引數
 * */
export function post_form(url, params = {}) {
  return new Promise((resolve, reject) => {
    service({
      url: url,
      method: "post",
      data: params,
      headers: {
        "Content-Type": "multipart/form-data;charset=UTF-8",
      },
    })
      .then((response) => {
        resolve(response);
      })
      .catch((error) => {
        reject(error);
      });
  });
}

export default {
  get,
  post,
  put,
  del,
  patch,
};
