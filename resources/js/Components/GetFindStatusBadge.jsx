
import { FINDPAYMENTSTATUS } from '@/lib/utils';
import { Badge } from '@/Components/ui/badge';

export default function GetFindStatusBadge({ status }) {

    const { PENDING, SUCCESS, FAILED } = FINDPAYMENTSTATUS;

    switch (status) {
        case PENDING:
            badge = "text-white bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-500 border-yellow-500"
            text = "Pending"
            break;
        case SUCCESS:
            badge = "text-white bg-gradient-to-r from-green-400 via-green-500 to-green-500 border-green-500"
            text = "Success"
            break;
        case FAILED:
            badge = "text-white bg-gradient-to-r from-red-400 via-red-500 to-red-500 border-red-500"
            text = "Failed"
            break;

        default:
            badge = "bg-slate-500"
            text = "-"
    }

    return (
        <Badge className={Badge}>{text}</Badge>
    )


}

