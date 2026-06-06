varying highp vec4 xlv_COLOR0;
varying highp vec2 xlv_TEXCOORD0;
uniform sampler2D DiffuseMap;
void main ()
{
  highp vec4 base_1;
  lowp vec4 tmpvar_2;
  tmpvar_2 = texture2D (DiffuseMap, xlv_TEXCOORD0);
  base_1 = tmpvar_2;
  gl_FragData[0] = (xlv_COLOR0 * base_1);
}

