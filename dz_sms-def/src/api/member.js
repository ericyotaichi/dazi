import { post, get, post_form } from "@/common/request.js";
import { DeleteCookie, GetCookie } from "@/common/cookie";
import store from "@/store";

// 忘記密碼相關
export function ForgetPassword(account) {
  return post("member/forget/1", {
    Account: account,
  });
}
export function ResetPassword(account, verity) {
  return post("member/forget/2", {
    Account: account,
    Verity: verity,
  });
}

// 會員資料相關
export function CheckAccount() {
  return get("member/point", {}, false).then((res) => {
    if (res.code != 200) {
      DeleteCookie("user_token");
      DeleteCookie("user_data");
      store.commit("SetUserData", null);
      store.commit("SetLoginStatus", false);
      return "error";
    } else {
      const user_data = JSON.parse(GetCookie("user_data"));
      res.Data == null || res.Data <= 0
        ? (user_data.Points = 0)
        : (user_data.Points = res.Data);
      store.commit("SetUserData", user_data);
      store.commit("SetLoginStatus", true);
      return res.Data;
    }
  });
}
export function Login(account, password) {
  return post("member/login", {
    Account: account,
    Passwd: password,
  });
}
export function SignUp(name, account, password) {
  return post("member/register", {
    Nickname: name,
    Account: account,
    Passwd: password,
  });
}
export function SignUpVerity(account, verity) {
  return post("member/verity", {
    Account: account,
    Verity: verity,
  });
}
export function GetMemberInfo() {
  return get("member/my");
}
export function UpdateMemberInfo(member_data) {
  return post("member/my", { Data: member_data });
}
export function UpdateMemberPassword(password) {
  return post("member/password", { Data: { Password: password } });
}
export function GetMIDValidate(id) {
  return post("member/mid", { Data: { TWID: id } });
}
export function UpdateMemberPointAlert(points) {
  return post("member/alert", { Data: { PointAlert: parseInt(points) } });
}

// 購買點數相關
export function GetTradeData() {
  return get("member/product/order/get");
}
export function CreateTradeData(payment, product_id) {
  return post("member/product/order/create", {
    Data: {
      Payment: payment,
      ProductID: product_id,
    },
  });
}
export function GetProductData() {
  return get("member/product/get");
}
export function GetMemberPoint(start_date = "", end_date = "") {
  if (start_date == "" || end_date == "") {
    return get("member/point");
  } else {
    return post("member/point", {
      Data: { DateStart: start_date, DateEnd: end_date },
    });
  }
}

// 罐頭訊息相關
export function GetMemberMessageTemplate() {
  return get("member/message/template/get");
}
export function DelMemberMessageTemplate(id) {
  return get("member/message/template/del/" + id);
}
export function UpdateMemberMessageTemplate(id, title, content) {
  return post("member/message/template/update", {
    Data: {
      MessageTemplateID: id,
      Title: title,
      Content: content,
    },
  });
}
export function CreateMemberMessageTemplate(title, content) {
  return post("member/message/template/create", {
    Data: { Title: title, Content: content },
  });
}

// 通訊錄相關
export function GetDirectoryGroup() {
  return get("member/contact/group/get");
}
export function GetDirectoryGroupPhone(id_list) {
  return post("member/contact/group/phone", { ID: id_list });
}
export function GetDirectoryContact(id) {
  return get("member/contact/get/" + id);
}
export function CreateDirectoryContact(
  group_id,
  name,
  phone,
  birthday,
  remark
) {
  return post("member/contact/create", {
    Data: {
      ContactGroupID: group_id,
      Name: name,
      Phone: phone,
      Birthday: birthday,
      Mark: remark,
    },
  });
}
export function UpdateDirectoryContact(
  id,
  name,
  phone,
  birthday,
  remark,
  group_id
) {
  return post("member/contact/update", {
    Data: {
      ContactID: id,
      Name: name,
      Phone: phone,
      Birthday: birthday,
      Mark: remark,
      ContactGroupID: parseInt(group_id),
    },
  });
}
export function DelDirectoryContact(id) {
  return get("member/contact/del/" + id);
}
export function CreateDirectoryGroup(title) {
  return post("member/contact/group/create", { Data: { Title: title } });
}
export function DelDirectoryGroup(id_list) {
  return post("member/contact/group/del", { ID: id_list });
}
export function UpdateDirectoryGroup(id, title) {
  return post("member/contact/group/update", {
    Data: { ContactGroupID: id, Title: title },
  });
}
export function UploadDirectoryFile(data) {
  const form = new FormData();
  Object.keys(data).forEach((item) => {
    form.append(item, data[item]);
  });
  return post_form("member/contact/create/csv", form);
}
