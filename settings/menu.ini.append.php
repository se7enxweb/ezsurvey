<?php  /* #?ini charset="utf-8"?

[NavigationPart]
Part[ezsurveynavigationpart]=Survey

[TopAdminMenu]
Tabs[]=survey

[Topmenu_survey]
# Icon - (optional) the name of an icon admin4 draws before the tab's name: a name of design.ini
#        [AdminDesignSettings] IconList[] (Bootstrap Icons); a name it does not know draws no icon.
Icon=ui-radios
Name=Survey
Tooltip=Add your own survey.
URL[]
URL[default]=survey/list
URL[browse]=survey/list
NavigationPartIdentifier=ezsurveynavigationpart

Enabled[]
Enabled[default]=true
Enabled[browse]=false
Enabled[edit]=false
Shown[]
Shown[default]=true
Shown[navigation]=true
Shown[browse]=false

Links[]
LinkNames[]
Links[default]=survey/list
PolicyList_default[]=survey/list

Links[relatedobjectconfig]=survey/relatedobjectconfig
PolicyList_relatedobjectconfig[]=survey/list


*/ ?>
