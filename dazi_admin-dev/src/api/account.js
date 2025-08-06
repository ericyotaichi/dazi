import { post, get } from "@/common/request";

export function Login(account, password) {
  return post("admin/login", {
    Account: account,
    Passwd: password,
  });
}

export function GetAdminUserData() {
  return get("admin/admin/get");
}
export function CreateAdminUserData(data) {
  return post("admin/admin/create", {
    Data: data,
  });
}
export function DeleteAdminUserData(id) {
  return get("admin/admin/del/" + id);
}
export function UpdateAdminUserData(data) {
  return post("admin/admin/update", {
    Data: data,
  });
}
