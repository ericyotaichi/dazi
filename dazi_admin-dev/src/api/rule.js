import { get, post } from "@/common/request";

export function GetRuleData() {
  return get("admin/message/rule/get");
}
export function CreateRuleData(data) {
  return post("admin/message/rule/create", { Data: data });
}
export function UpdateRuleData(data) {
  return post("admin/message/rule/update", { Data: data });
}
export function DeleteRuleData(id) {
  return post("admin/message/rule/del/" + id);
}
