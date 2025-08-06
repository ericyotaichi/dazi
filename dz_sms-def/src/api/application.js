import { get } from "@/common/request.js";

export function SendApiServiceApply() {
  return get("member/api_service");
}
export function SendAttrServiceApply() {
  return get("member/attr");
}
export function SendMMSServiceApply() {
  return get("member/mms");
}
